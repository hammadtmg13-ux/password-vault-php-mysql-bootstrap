/* SecureVault - Generator, strength meter, copy, show/hide, search, filter, favourites */

// Character sets for the generator
var CHARSETS = {
    lower: 'abcdefghijklmnopqrstuvwxyz',
    upper: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
    numbers: '0123456789',
    symbols: '!@#$%^&*()-_=+[]{};:,.<>?'
};

// Build a password from the selected options
function generatePassword(length, useUpper, useLower, useNumbers, useSymbols) {
    var pool = '';
    if (useLower) pool += CHARSETS.lower;
    if (useUpper) pool += CHARSETS.upper;
    if (useNumbers) pool += CHARSETS.numbers;
    if (useSymbols) pool += CHARSETS.symbols;
    if (!pool) pool = CHARSETS.lower;

    var result = '';
    var cryptoObj = window.crypto || window.msCrypto;
    for (var i = 0; i < length; i++) {
        var idx;
        if (cryptoObj && cryptoObj.getRandomValues) {
            var arr = new Uint32Array(1);
            cryptoObj.getRandomValues(arr);
            idx = arr[0] % pool.length;
        } else {
            idx = Math.floor(Math.random() * pool.length);
        }
        result += pool.charAt(idx);
    }
    return result;
}

// Score a password: 0-2 Weak, 3 Fair, 4-5 Good, 6 Strong
function passwordStrength(password) {
    var score = 0;
    if (password.length >= 8) score++;
    if (password.length >= 12) score++;
    if (password.length >= 16) score++;
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) score++;
    if (/[0-9]/.test(password)) score++;
    if (/[^a-zA-Z0-9]/.test(password)) score++;
    if (score <= 2) return { label: 'Weak', percent: 25, cls: 'weak' };
    if (score === 3) return { label: 'Fair', percent: 50, cls: 'fair' };
    if (score <= 5) return { label: 'Good', percent: 75, cls: 'good' };
    return { label: 'Strong', percent: 100, cls: 'strong' };
}

// Update the strength meter UI for a given password
function updateStrengthMeter(password) {
    var meter = document.getElementById('strengthFill');
    var label = document.getElementById('strengthLabel');
    if (!meter || !label) return;
    var result = passwordStrength(password);
    meter.style.width = result.percent + '%';
    meter.style.background = result.cls === 'weak' ? '#f87171'
        : result.cls === 'fair' ? '#fb923c'
        : result.cls === 'good' ? '#60a5fa' : '#10b981';
    label.textContent = result.label;
    label.className = 'strength-label ' + result.cls;
    var hidden = document.getElementById('generatedStrength');
    if (hidden) hidden.value = result.label;
}

// Generator page wiring
function initGenerator() {
    var slider = document.getElementById('lengthSlider');
    var lengthLabel = document.getElementById('lengthValue');
    var output = document.getElementById('generatedPassword');
    var generateBtn = document.getElementById('generateBtn');
    if (!slider || !output) return;

    function currentOptions() {
        return {
            upper: document.getElementById('optUpper').checked,
            lower: document.getElementById('optLower').checked,
            numbers: document.getElementById('optNumbers').checked,
            symbols: document.getElementById('optSymbols').checked
        };
    }

    function doGenerate() {
        var opts = currentOptions();
        var len = parseInt(slider.value, 10);
        var pw = generatePassword(len, opts.upper, opts.lower, opts.numbers, opts.symbols);
        output.textContent = pw;
        updateStrengthMeter(pw);
    }

    slider.addEventListener('input', function () {
        lengthLabel.textContent = slider.value;
        doGenerate();
    });
    ['optUpper', 'optLower', 'optNumbers', 'optSymbols'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) el.addEventListener('change', doGenerate);
    });
    if (generateBtn) generateBtn.addEventListener('click', doGenerate);

    lengthLabel.textContent = slider.value;
    doGenerate();
}

// Copy text to clipboard, with a fallback for older browsers
function copyText(text, btn) {
    function done() {
        if (btn) {
            var original = btn.textContent;
            btn.textContent = 'Copied!';
            setTimeout(function () { btn.textContent = original; }, 1500);
        }
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(done).catch(function () { fallbackCopy(text); done(); });
    } else {
        fallbackCopy(text);
        done();
    }
}

function fallbackCopy(text) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); } catch (e) {}
    document.body.removeChild(ta);
}

// Copy a password from a button carrying data-copy
function initCopyButtons() {
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            copyText(btn.getAttribute('data-copy'), btn);
        });
    });
}

// Copy the generated password
function initGeneratedCopy() {
    var btn = document.getElementById('copyGeneratedBtn');
    var output = document.getElementById('generatedPassword');
    if (btn && output) {
        btn.addEventListener('click', function () {
            copyText(output.textContent, btn);
        });
    }
}

// Show or hide a password value in the vault table
function initShowHide() {
    document.querySelectorAll('[data-toggle-pw]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = document.getElementById(btn.getAttribute('data-toggle-pw'));
            if (!target) return;
            var real = target.getAttribute('data-real');
            if (target.textContent === '••••••••') {
                target.textContent = real;
                btn.textContent = 'Hide';
            } else {
                target.textContent = '••••••••';
                btn.textContent = 'Show';
            }
        });
    });
}

// Search and category filter for the vault table
function initVaultFilter() {
    var search = document.getElementById('vaultSearch');
    var filter = document.getElementById('categoryFilter');
    var rows = document.querySelectorAll('#vaultTable tbody tr');
    var empty = document.getElementById('vaultEmpty');
    if (!search || !filter || !rows.length) return;

    function applyFilter() {
        var q = search.value.trim().toLowerCase();
        var cat = filter.value;
        var visible = 0;
        rows.forEach(function (row) {
            var hay = (row.getAttribute('data-site') + ' ' + row.getAttribute('data-user')).toLowerCase();
            var rowCat = row.getAttribute('data-category');
            var match = (!q || hay.indexOf(q) !== -1) && (!cat || rowCat === cat);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        if (empty) empty.style.display = visible === 0 ? '' : 'none';
    }

    search.addEventListener('input', applyFilter);
    filter.addEventListener('change', applyFilter);
}

// Favourite star toggling (visual, plus a server link handles the database)
function initFavourites() {
    document.querySelectorAll('.fav-btn[data-fav-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            btn.classList.toggle('active');
            btn.textContent = btn.classList.contains('active') ? '★' : '☆';
        });
    });
}

// Save the generated password into the vault form
function initSaveGenerated() {
    var btn = document.getElementById('saveGeneratedBtn');
    var output = document.getElementById('generatedPassword');
    var siteInput = document.getElementById('saveSite');
    var passInput = document.getElementById('savePassword');
    var form = document.getElementById('saveGeneratedForm');
    if (!btn || !output || !form) return;
    btn.addEventListener('click', function () {
        passInput.value = output.textContent;
        if (!siteInput.value) siteInput.focus();
    });
}

// Quick generator preview on the dashboard
function initQuickGenerator() {
    var btn = document.getElementById('quickGenerateBtn');
    var out = document.getElementById('quickPassword');
    if (!btn || !out) return;
    btn.addEventListener('click', function () {
        out.textContent = generatePassword(16, true, true, true, true);
    });
}

document.addEventListener('DOMContentLoaded', function () {
    initGenerator();
    initCopyButtons();
    initGeneratedCopy();
    initShowHide();
    initVaultFilter();
    initFavourites();
    initSaveGenerated();
    initQuickGenerator();
});
