<?php

session_start();

$conn = new mysqli("localhost", "root", "", "pupstc_canteen_db");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

$uid  = (int)$_SESSION['user_id'];
$uRow = $conn->query("SELECT firstname, lastname FROM users WHERE id = $uid")->fetch_assoc();
$studentName = htmlspecialchars(trim($uRow['firstname'] . ' ' . $uRow['lastname']));
$studentId   = 'student_' . $uid;

$menuResult = $conn->query("SELECT * FROM menu_items WHERE is_active = 1 ORDER BY id");
$menuItems = [];
while ($row = $menuResult->fetch_assoc()) {
    $menuItems[] = $row;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CanTech | PUP Sto. Tomas | Student Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body>

    <!-- Navigation bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                CanTECH
            </a>
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item mx-3">
                        <a class="nav-link fw-semibold" href="#">
                            <?= $studentName ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-danger btn-sm" href="logout.php"
                            onclick="return confirm('Are you sure you want to logout?');">
                            Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Banner and search -->
    <div class="container py-4">
        <div class="mb-4">
            <h2 class="fw-bold">Hello, <?= htmlspecialchars(explode(' ', $studentName)[0]) ?>!</h2>
            <p class="text-muted">Order now, scan later!</p>
        </div>
        <div class="row g-2 mb-3">
            <div class="col-10">
                <input type="text" id="searchInput" class="form-control rounded-3"
                    placeholder="Search food..." oninput="renderMenu()" />
            </div>
            <div class="col-2 d-grid">
                <button class="btn btn-outline-danger rounded-3" onclick="clearSearch()">Clear</button>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 mb-4" id="categoryBtns"></div>
        <div class="row g-3" id="menuGrid"></div>
    </div>

    <!-- Bottom navigation -->
    <div class="navbar fixed-bottom border-top shadow-sm py-3 bg-body">
        <div class="container d-flex justify-content-around">
            <button class="btn btn-secondary d-flex align-items-center gap-2 position-relative rounded-3 px-3"
                onclick="openOrdersModal()">
                <i class="bi bi-clock-history"></i>
                <span>History</span>
                <span class="badge bg-danger rounded-pill position-absolute top-0 end-0 d-none"
                    id="pendingBadge">0</span>
            </button>
            <button class="btn btn-primary d-flex align-items-center gap-2 position-relative rounded-3 px-3"
                onclick="openCartModal()">
                <i class="bi bi-cart3"></i>
                <span>Cart</span>
                <span class="badge bg-white text-primary rounded-pill position-absolute top-0 end-0 d-none"
                    id="cartCountBadge">0</span>
            </button>
        </div>
    </div>

    <!-- Cart modal -->
    <div class="modal fade" id="cartModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Your Cart</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="cartBody"></div>
                <div class="modal-footer flex-column" id="cartFooter"></div>
            </div>
        </div>
    </div>

    <!-- Order history modal -->
    <div class="modal fade" id="ordersModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Order History</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="ordersBody"></div>
            </div>
        </div>
    </div>

    <!-- QR code modal -->
    <div class="modal fade" id="qrModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center">
                <div class="modal-body p-4">
                    <i class="bi bi-qr-code text-primary fs-1 mb-2"></i>
                    <h5 class="fw-bold mb-1">Order QR Code</h5>
                    <p class="text-muted small mb-3">
                        Show this to the cashier to pay or claim your food.
                    </p>
                    <div class="d-flex justify-content-center mb-3">
                        <div class="border border-2 rounded p-2">
                            <div id="qrCodeContainer"></div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <code class="text-muted small" id="qrOrderCode"></code>
                    </div>
                    <div class="mb-3" id="qrStatusBadge"></div>
                    <div class="bg-light rounded p-3 text-start mb-3" id="qrOrderSummary"></div>
                    <button class="btn btn-secondary w-100" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-4 text-center text-muted border-top bg-body" style="margin-bottom: 70px;">
        <small>&copy; 2026 CanTech GRP 3 | PUP Sto. Tomas Campus</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const menuItems = <?= json_encode($menuItems) ?>;
        const studentId = '<?= $studentId ?>';
        let activeCategory = 'All';
        let cart = {};

        function buildCategories() {
            const cats = ['All', ...new Set(menuItems.map(i => i.category))];
            const container = document.getElementById('categoryBtns');
            container.innerHTML = '';
            cats.forEach(cat => {
                const btn = document.createElement('button');
                btn.className = 'btn btn-outline-primary btn-sm rounded-3 px-3' + (cat === 'All' ? ' active' : '');
                btn.textContent = cat;
                btn.dataset.cat = cat;
                btn.onclick = () => setCategory(btn, cat);
                container.appendChild(btn);
            });
        }

        function setCategory(el, cat) {
            activeCategory = cat;
            document.querySelectorAll('#categoryBtns .btn').forEach(b => b.classList.remove('active'));
            el.classList.add('active');
            renderMenu();
        }

        function clearSearch() {
            document.getElementById('searchInput').value = '';
            renderMenu();
        }

        function renderMenu() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            const grid = document.getElementById('menuGrid');
            grid.innerHTML = '';

            const filtered = menuItems.filter(item => {
                const matchCat = activeCategory === 'All' || item.category === activeCategory;
                const matchSearch = item.name.toLowerCase().includes(search);
                return matchCat && matchSearch;
            });

            if (filtered.length === 0) {
                grid.innerHTML = '<p class="text-muted">No items found.</p>';
                return;
            }

            filtered.forEach(item => {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-4 col-lg-3';
                col.innerHTML = `
                    <div class="card h-100 shadow-sm">
                        <img src="${item.image ? '../' + item.image : 'https://placehold.co/300x160/1a1a1a/aaaaaa?text=No+Image'}"
                             class="card-img-top" alt="${item.name}" style="height:140px;object-fit:cover;">
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title fw-bold mb-0">${item.name}</h6>
                            <small class="text-muted">${item.category}</small>
                            <p class="mt-auto mb-2 fw-semibold text-primary">₱${parseFloat(item.price).toFixed(2)}</p>
                            <button class="btn btn-primary btn-sm w-100" onclick="addToCart(${item.id})">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                `;
                grid.appendChild(col);
            });
        }

        function addToCart(itemId) {
            const item = menuItems.find(i => i.id == itemId);
            if (!item) return;
            if (cart[itemId]) {
                cart[itemId].qty++;
            } else {
                cart[itemId] = { ...item, qty: 1 };
            }
            updateCartBadge();
            showToast(`${item.name} added to cart!`);
        }

        function updateCartBadge() {
            const badge = document.getElementById('cartCountBadge');
            const total = Object.values(cart).reduce((s, i) => s + i.qty, 0);
            badge.textContent = total;
            badge.classList.toggle('d-none', total === 0);
        }

        function openCartModal() {
            const body = document.getElementById('cartBody');
            const footer = document.getElementById('cartFooter');
            const items = Object.values(cart);

            if (items.length === 0) {
                body.innerHTML = '<p class="text-muted text-center py-3">Your cart is empty.</p>';
                footer.innerHTML = '';
                new bootstrap.Modal(document.getElementById('cartModal')).show();
                return;
            }

            updateCartContent();
            new bootstrap.Modal(document.getElementById('cartModal')).show();
        }

        function updateCartContent() {
            const body = document.getElementById('cartBody');
            const footer = document.getElementById('cartFooter');
            const items = Object.values(cart);

            if (items.length === 0) {
                body.innerHTML = '<p class="text-muted text-center py-3">Your cart is empty.</p>';
                footer.innerHTML = '';
                return;
            }

            let html = '<ul class="list-group list-group-flush">';
            let grand = 0;
            items.forEach(item => {
                const sub = item.qty * parseFloat(item.price);
                grand += sub;
                html += `
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <div>
                            <span class="fw-semibold">${item.name}</span>
                            <br><small class="text-muted">₱${parseFloat(item.price).toFixed(2)} each</small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="d-flex align-items-center border rounded">
                                <button class="btn btn-sm btn-light" onclick="decreaseQty(${item.id})">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <span class="px-3">${item.qty}</span>
                                <button class="btn btn-sm btn-light" onclick="increaseQty(${item.id})">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                            <span class="fw-bold text-primary min-width-100px text-end">₱${sub.toFixed(2)}</span>
                        </div>
                    </li>`;
            });
            html += '</ul>';
            body.innerHTML = html;

           footer.innerHTML = `
    <div class="w-100 d-flex justify-content-between fw-bold fs-6 mb-2">
        <span>Total</span><span class="text-primary">₱${grand.toFixed(2)}</span>
    </div>
    <div class="w-100 d-flex gap-2">
        <button class="btn btn-outline-primary w-50">Take Out</button>
        <button class="btn btn-primary w-50">Dine In</button>
    </div>
`;
        }

        function increaseQty(itemId) {
            if (cart[itemId]) {
                cart[itemId].qty++;
                updateCartContent();
            }
        }

        function decreaseQty(itemId) {
            if (cart[itemId]) {
                if (cart[itemId].qty > 1) {
                    cart[itemId].qty--;
                    updateCartContent();
                } else {
                    removeFromCart(itemId);
                }
            }
        }

        function removeFromCart(itemId) {
            delete cart[itemId];
            updateCartBadge();
            updateCartContent();
        }

        function clearCart() {
            cart = {};
            updateCartBadge();
            bootstrap.Modal.getInstance(document.getElementById('cartModal'))?.hide();
        }

        function placeOrder(total) {
            const items = Object.values(cart).map(i => ({
                id: i.id,
                qty: i.qty,
                price: i.price
            }));
            fetch('place_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ items, total })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('cartModal'))?.hide();
                    clearCart();
                    showToast('Order placed! Show your QR code at the cashier.', 'success');
                } else {
                    alert('Error: ' + (data.message || 'Could not place order.'));
                }
            })
            .catch(() => alert('Network error. Please try again.'));
        }

        function openOrdersModal() {
            const body = document.getElementById('ordersBody');
            body.innerHTML = '<p class="text-center text-muted py-3">Loading...</p>';
            new bootstrap.Modal(document.getElementById('ordersModal')).show();

            fetch('get_orders.php')
            .then(r => r.json())
            .then(orders => {
                if (!orders.length) {
                    body.innerHTML = '<p class="text-center text-muted py-3">No orders yet.</p>';
                    return;
                }
                let html = '';
                orders.forEach(o => {
                    const badgeClass = {
                        pending: 'bg-warning text-dark',
                        confirmed: 'bg-info text-dark',
                        ready: 'bg-success',
                        cancelled: 'bg-danger'
                    }[o.status] || 'bg-secondary';

                    html += `
                        <div class="card mb-3 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold">${o.order_code}</span>
                                    <span class="badge ${badgeClass}">${o.status}</span>
                                </div>
                                <small class="text-muted">${o.created_at}</small>
                                <p class="mb-1 mt-2 fw-semibold text-primary">₱${parseFloat(o.total_price).toFixed(2)}</p>
                                <button class="btn btn-sm btn-outline-primary w-100 mt-1"
                                    onclick="showQr('${o.order_code}', '${o.status}', ${JSON.stringify(o.items).replace(/'/g,"&#39;")})">
                                    <i class="bi bi-qr-code"></i> View QR
                                </button>
                            </div>
                        </div>`;
                });
                body.innerHTML = html;
            })
            .catch(() => {
                body.innerHTML = '<p class="text-danger text-center">Failed to load orders.</p>';
            });
        }

        function showQr(orderCode, status, items) {
            document.getElementById('qrOrderCode').textContent = orderCode;

            const badgeClass = {
                pending: 'bg-warning text-dark',
                confirmed: 'bg-info text-dark',
                ready: 'bg-success text-white',
                cancelled: 'bg-danger text-white'
            }[status] || 'bg-secondary text-white';
            document.getElementById('qrStatusBadge').innerHTML = 
                `<span class="badge ${badgeClass} px-3 py-2">${status.toUpperCase()}</span>`;

            let summaryHtml = '';
            if (Array.isArray(items)) {
                items.forEach(i => {
                    summaryHtml += `<div class="d-flex justify-content-between">
                        <span>${i.name} × ${i.qty}</span>
                        <span>₱${(i.price * i.qty).toFixed(2)}</span>
                    </div>`;
                });
            }
            document.getElementById('qrOrderSummary').innerHTML = summaryHtml || orderCode;

            const qrContainer = document.getElementById('qrCodeContainer');
            qrContainer.innerHTML = `<img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=${encodeURIComponent(orderCode)}" alt="QR Code" width="180" height="180">`;

            bootstrap.Modal.getInstance(document.getElementById('ordersModal'))?.hide();
            new bootstrap.Modal(document.getElementById('qrModal')).show();
        }

        function showToast(msg, type = 'primary') {
            const t = document.createElement('div');
            t.className = `toast align-items-center text-bg-${type} border-0 show position-fixed bottom-0 end-0 m-3`;
            t.style.zIndex = 9999;
            t.innerHTML = `<div class="d-flex">
                <div class="toast-body">${msg}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" onclick="this.closest('.toast').remove()"></button>
            </div>`;
            document.body.appendChild(t);
            setTimeout(() => t.remove(), 3000);
        }

        buildCategories();
        renderMenu();
    </script>

</body>

</html>