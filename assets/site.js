// India Pincode Directory - front-end behaviour

var BASE_URL = window.BASE_URL || '';

// PIN code form on homepage -> /pincode/<code>
function goPincode(form) {
    var input = form.querySelector('input');
    var code = input.value.trim();
    if (!/^\d{6}$/.test(code)) {
        alert('Please enter a 6-digit PIN code.');
        return false;
    }
    window.location = BASE_URL + '/pincode/' + code;
    return false;
}

// State -> District -> Post Office dropdown chain
function bindDropdowns() {
    var stateSel = document.getElementById('sel-state');
    var districtSel = document.getElementById('sel-district');
    var officeSel = document.getElementById('sel-office');
    var goBtn = document.getElementById('btn-go-office');
    if (!stateSel || !districtSel || !officeSel) return;

    function fill(sel, items, textFn, valueFn, firstLabel) {
        sel.innerHTML = '';
        var first = document.createElement('option');
        first.value = '';
        first.textContent = firstLabel;
        sel.appendChild(first);
        items.forEach(function (it) {
            var opt = document.createElement('option');
            opt.value = valueFn(it);
            opt.textContent = textFn(it);
            sel.appendChild(opt);
        });
    }

    stateSel.addEventListener('change', function () {
        officeSel.innerHTML = '<option value="">-- Select Post Office --</option>';
        goBtn.disabled = true;
        var stateId = stateSel.value;
        if (!stateId) {
            districtSel.innerHTML = '<option value="">-- Select District --</option>';
            districtSel.disabled = true;
            officeSel.disabled = true;
            return;
        }
        fetch(BASE_URL + '/ajax.php?action=districts&state_id=' + encodeURIComponent(stateId))
            .then(function (r) { return r.json(); })
            .then(function (items) {
                fill(districtSel, items, function (d) { return d.name; }, function (d) { return d.id; }, '-- Select District --');
                districtSel.disabled = false;
                officeSel.disabled = true;
            })
            .catch(function () { alert('Could not load districts. Please try again.'); });
    });

    districtSel.addEventListener('change', function () {
        goBtn.disabled = true;
        var districtId = districtSel.value;
        if (!districtId) {
            officeSel.innerHTML = '<option value="">-- Select Post Office --</option>';
            officeSel.disabled = true;
            return;
        }
        fetch(BASE_URL + '/ajax.php?action=offices&district_id=' + encodeURIComponent(districtId))
            .then(function (r) { return r.json(); })
            .then(function (items) {
                fill(officeSel, items, function (o) { return o.office_name + ' (' + o.pincode + ')'; }, function (o) { return o.id; }, '-- Select Post Office --');
                officeSel.disabled = false;
            })
            .catch(function () { alert('Could not load post offices. Please try again.'); });
    });

    officeSel.addEventListener('change', function () {
        goBtn.disabled = !officeSel.value;
    });

    goBtn.addEventListener('click', function () {
        var id = officeSel.value;
        if (id) {
            window.location = BASE_URL + '/office/' + id;
        }
    });
}

// District page search box: reloads the list from the server (works across all pages)
function bindTableFilter() {
    var input = document.getElementById('filter');
    if (!input) return;
    var timer = null;
    input.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
            var url = new URL(window.location.href);
            if (input.value.trim() === '') {
                url.searchParams.delete('f');
            } else {
                url.searchParams.set('f', input.value.trim());
            }
            url.searchParams.delete('page');
            window.location = url.toString();
        }, 500);
    });
    var form = input.closest('form');
    if (form) form.addEventListener('submit', function (e) { e.preventDefault(); });
}

document.addEventListener('DOMContentLoaded', function () {
    bindDropdowns();
    bindTableFilter();
});
