@extends('layouts.admin-shell')

@section('title', 'Property')

@section('page_title')
    <div class="page-title-center">
        <h1>Property Inventory</h1>
        <p>Manage Redlion property listings across Mindanao areas</p>
    </div>
@endsection

@section('page_action')
    <a href="#" class="property-action-btn">+ Add Property</a>
@endsection

@section('content')
<style>
    .page-title-center {
        text-align: center;
        width: 100%;
    }

    .page-title-center h1 {
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }

    .page-title-center p {
        font-size: 14px;
        color: #64748b;
        margin-top: 4px;
    }

    .property-action-btn {
        display: inline-flex;
        padding: 10px 18px;
        background: linear-gradient(135deg, #b91c1c, #dc2626);
        color: #fff;
        font-weight: 700;
        border-radius: 12px;
        text-decoration: none;
        box-shadow: 0 10px 20px rgba(220, 38, 38, 0.25);
    }

    .property-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    .property-card {
        background: #fff;
        border-radius: 12px;
        padding: 14px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.055);
        border: 1px solid #e5e7eb;
        position: relative;
        overflow: hidden;
    }

    .property-card-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: grid;
        place-items: center;
        margin-bottom: 8px;
        background: linear-gradient(135deg, #fee2e2, #fef3c7);
        color: #b91c1c;
        font-size: 15px;
        font-weight: 900;
        box-shadow: 0 6px 14px rgba(220, 38, 38, 0.10);
    }

    .property-card .metric {
        font-size: 24px;
        font-weight: 800;
        color: #b91c1c;
        margin-bottom: 4px;
    }

    .property-card h2 {
        margin: 0 0 6px;
        font-size: 15px;
        color: #0f172a;
    }

    .property-card p {
        color: #64748b;
        font-size: 12px;
        line-height: 1.45;
    }

    .table-tools {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }

    .search-box,
    .area-select {
        padding: 12px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        font-size: 14px;
        outline: none;
    }

    .search-box {
        min-width: 260px;
    }

    .area-select {
        min-width: 220px;
        background: #fff;
    }

    .property-table-wrapper {
        background: #ffffff;
        border-radius: 12px;
        padding: 14px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.055);
        border: 1px solid #e5e7eb;
        overflow-x: auto;
    }

    .property-table {
        width: 100%;
        border-collapse: collapse;
    }

    .property-table th {
        background: #0f172a;
        color: #ffffff;
        text-align: left;
        padding: 14px;
        font-size: 14px;
    }

    .property-table td {
        padding: 15px 14px;
        border-bottom: 1px solid #e5e7eb;
        color: #334155;
        font-size: 14px;
    }

    .price {
        font-weight: 700;
        color: #b91c1c;
    }

    .status {
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        background: #dcfce7;
        color: #166534;
    }

    .status.warning {
        background: #fef3c7;
        color: #92400e;
    }

    body.dark-mode .page-title-center h1,
    body.dark-mode .property-card h2 {
        color: #ffffff;
    }

    body.dark-mode .page-title-center p,
    body.dark-mode .property-card p {
        color: #d5deea;
    }

    body.dark-mode .property-card,
    body.dark-mode .property-table-wrapper,
    body.dark-mode .search-box,
    body.dark-mode .area-select {
        background: #1b2638;
        border-color: #334155;
        color: #f1f5f9;
        box-shadow: 0 18px 45px rgba(0, 0, 0, .25);
    }

    body.dark-mode .search-box::placeholder {
        color: #94a3b8;
    }

    body.dark-mode .property-card .metric,
    body.dark-mode .price {
        color: #5eead4;
    }

    body.dark-mode .property-card-icon {
        background: linear-gradient(135deg, rgba(250, 204, 21, .2), rgba(220, 38, 38, .24));
        color: #facc15;
        box-shadow: 0 14px 28px rgba(0, 0, 0, .22);
    }

    body.dark-mode .property-table th {
        background: #223047;
        color: #ffffff;
    }

    body.dark-mode .property-table td {
        border-bottom-color: #334155;
        color: #e2e8f0;
    }

    body.dark-mode .status {
        background: rgba(34, 197, 94, .18);
        color: #86efac;
    }

    body.dark-mode .status.warning {
        background: rgba(245, 158, 11, .2);
        color: #fcd34d;
    }
</style>

<div class="property-stats">
    <div class="property-card">
        <div class="property-card-icon">&#8962;</div>
        <div class="metric">128</div>
        <h2>Active Listings</h2>
        <p>Properties currently available across Mindanao communities.</p>
    </div>

    <div class="property-card">
        <div class="property-card-icon">&#128221;</div>
        <div class="metric">42</div>
        <h2>Reserved Units</h2>
        <p>Units with ongoing buyer documentation and payment review.</p>
    </div>

    <div class="property-card">
        <div class="property-card-icon">&#10010;</div>
        <div class="metric">18</div>
        <h2>New This Month</h2>
        <p>Freshly uploaded homes, lots, and premium developments.</p>
    </div>
</div>

<div class="property-table-wrapper">
    <div class="table-tools">
        <input type="text" id="propertySearch" class="search-box" placeholder="Search property, location, price, or status...">

        <select id="areaFilter" class="area-select">
            <option value="all">All Mindanao Areas</option>
            <option value="Cagayan de Oro City">Cagayan de Oro City</option>
            <option value="Davao City">Davao City</option>
            <option value="Iligan City">Iligan City</option>
            <option value="Bukidnon">Bukidnon</option>
            <option value="General Santos City">General Santos City</option>
        </select>
    </div>

    <table class="property-table">
        <thead>
            <tr>
                <th>Property</th>
                <th>Location</th>
                <th>Price</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody id="propertyTableBody">
            <tr data-area="Cagayan de Oro City">
                <td>Villa de Oro Heights</td>
                <td>Cagayan de Oro City</td>
                <td class="price">₱3,500,000</td>
                <td><span class="status">Available</span></td>
            </tr>

            <tr data-area="Davao City">
                <td>Davao Prime Residences</td>
                <td>Davao City</td>
                <td class="price">₱5,800,000</td>
                <td><span class="status warning">Reserved</span></td>
            </tr>

            <tr data-area="Iligan City">
                <td>Iligan Coastal Homes</td>
                <td>Iligan City</td>
                <td class="price">₱4,100,000</td>
                <td><span class="status">Available</span></td>
            </tr>

            <tr data-area="Bukidnon">
                <td>Bukidnon Highland Lots</td>
                <td>Bukidnon</td>
                <td class="price">₱2,950,000</td>
                <td><span class="status">Available</span></td>
            </tr>

            <tr data-area="General Santos City">
                <td>Gensan Urban Villas</td>
                <td>General Santos City</td>
                <td class="price">₱4,750,000</td>
                <td><span class="status warning">Reserved</span></td>
            </tr>
        </tbody>
    </table>
</div>

<script>
    const searchInput = document.getElementById('propertySearch');
    const areaFilter = document.getElementById('areaFilter');
    const rows = document.querySelectorAll('#propertyTableBody tr');

    function filterTable() {
        const searchValue = searchInput.value.toLowerCase();
        const selectedArea = areaFilter.value;

        rows.forEach(row => {
            const rowText = row.innerText.toLowerCase();
            const rowArea = row.getAttribute('data-area');

            const matchesSearch = rowText.includes(searchValue);
            const matchesArea = selectedArea === 'all' || rowArea === selectedArea;

            row.style.display = matchesSearch && matchesArea ? '' : 'none';
        });
    }

    searchInput.addEventListener('keyup', filterTable);
    areaFilter.addEventListener('change', filterTable);
</script>
@endsection
