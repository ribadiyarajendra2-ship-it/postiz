// Admin panel: state -> district chain for the edit/add form

document.addEventListener('DOMContentLoaded', function () {
    var stateSel = document.getElementById('admin-state');
    var districtSel = document.getElementById('admin-district');
    if (!stateSel || !districtSel) return;

    // Preload districts when editing (state already selected server-side)
    if (stateSel.value) {
        // If a district is already selected by the server (edit mode), keep it
        if (!districtSel.value) {
            loadDistricts(stateSel.value, '');
        }
    }

    stateSel.addEventListener('change', function () {
        districtSel.innerHTML = '<option value="">-- Select District --</option>';
        districtSel.disabled = !stateSel.value;
        if (stateSel.value) {
            loadDistricts(stateSel.value, '');
        }
    });

    function loadDistricts(stateId, currentDistrictId) {
        fetch(window.BASE_URL + '/ajax.php?action=districts&state_id=' + encodeURIComponent(stateId))
            .then(function (r) { return r.json(); })
            .then(function (items) {
                districtSel.innerHTML = '<option value="">-- Select District --</option>';
                items.forEach(function (d) {
                    var opt = document.createElement('option');
                    opt.value = d.id;
                    opt.textContent = d.name;
                    if (String(d.id) === String(currentDistrictId)) opt.selected = true;
                    districtSel.appendChild(opt);
                });
                districtSel.disabled = false;
            });
    }
});
