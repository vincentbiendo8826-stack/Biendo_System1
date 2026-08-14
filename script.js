// Populates the #supplier_id <select> using data pulled from the
// Microservice System (port 81), via our own fetch_api.php proxy.
//
// selectedId (optional): pre-select this supplier when editing a product.
function populateSupplierDropdown(selectedId) {
    const select = document.getElementById('supplier_id');
    if (!select) return;

    select.innerHTML = '<option value="">Loading suppliers...</option>';

    fetch('fetch_api.php')
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                select.innerHTML = '<option value="">Microservice unavailable</option>';
                console.error('Microservice error:', data.error);
                return;
            }

            select.innerHTML = '<option value="">-- Select Supplier --</option>';
            data.forEach(supplier => {
                const opt = document.createElement('option');
                opt.value = supplier.id;
                opt.textContent = supplier.supplier_name;
                opt.dataset.supplierName = supplier.supplier_name;
                if (selectedId && String(selectedId) === String(supplier.id)) {
                    opt.selected = true;
                }
                select.appendChild(opt);
            });
        })
        .catch(err => {
            select.innerHTML = '<option value="">Failed to load suppliers</option>';
            console.error('Fetch failed:', err);
        });
}

// Keep a hidden field in sync with the chosen supplier's name so we can
// store a readable label alongside supplier_id in the products table.
document.addEventListener('change', function (e) {
    if (e.target && e.target.id === 'supplier_id') {
        const hidden = document.getElementById('supplier_name');
        const opt = e.target.options[e.target.selectedIndex];
        if (hidden) hidden.value = opt ? (opt.dataset.supplierName || '') : '';
    }
});
