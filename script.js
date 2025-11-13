let cart = [];

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    loadCartFromStorage();
    updateCartDisplay();
    
    // Category tabs
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const category = this.dataset.category;
            document.querySelectorAll('.menu-item').forEach(item => {
                if(category === 'all' || item.dataset.category === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
    
    // Add to cart buttons
    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nama = this.dataset.nama;
            const harga = parseFloat(this.dataset.harga);
            
            addToCart({id, nama, harga});
            showNotification(`${nama} ditambahkan ke keranjang!`);
        });
    });
    
    // Checkout button
    document.getElementById('checkoutBtn').addEventListener('click', checkout);
});

function addToCart(item) {
    const existingItem = cart.find(i => i.id === item.id);
    
    if(existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({...item, quantity: 1});
    }
    
    updateCartDisplay();
    saveCartToStorage();
}

function removeFromCart(id) {
    cart = cart.filter(item => item.id !== id);
    updateCartDisplay();
    saveCartToStorage();
}

function updateQuantity(id, change) {
    const item = cart.find(i => i.id === id);
    if(item) {
        item.quantity += change;
        if(item.quantity <= 0) {
            removeFromCart(id);
        } else {
            updateCartDisplay();
            saveCartToStorage();
        }
    }
}

function updateCartDisplay() {
    const cartItems = document.getElementById('cartItems');
    const totalPrice = document.getElementById('totalPrice');
    const checkoutBtn = document.getElementById('checkoutBtn');
    
    if(cart.length === 0) {
        cartItems.innerHTML = '<p style="text-align: center; color: #999;">Keranjang kosong</p>';
        totalPrice.textContent = '0';
        checkoutBtn.disabled = true;
    } else {
        let html = '';
        let total = 0;
        
        cart.forEach(item => {
            const subtotal = item.harga * item.quantity;
            total += subtotal;
            
            html += `
                <div class="cart-item">
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.nama}</div>
                        <div class="cart-item-price">Rp ${item.harga.toLocaleString('id-ID')}</div>
                    </div>
                    <div class="quantity-controls">
                        <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                        <span class="quantity">${item.quantity}</span>
                        <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                    </div>
                    <span class="remove-btn" onclick="removeFromCart(${item.id})">🗑️</span>
                </div>
            `;
        });
        
        cartItems.innerHTML = html;
        totalPrice.textContent = total.toLocaleString('id-ID');
        checkoutBtn.disabled = false;
    }
}

function checkout() {
    const meja = document.getElementById('tableSelect').value;
    
    if(!meja) {
        showNotification('Silakan pilih meja terlebih dahulu!', 'error');
        return;
    }
    
    fetch('order_handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=checkout&meja=${meja}&items=${encodeURIComponent(JSON.stringify(cart))}`
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showNotification(`Pesanan berhasil! Order #${data.order_id}`, 'success');
            cart = [];
            updateCartDisplay();
            saveCartToStorage();
            document.getElementById('tableSelect').value = '';
        }
    })
    .catch(error => {
        showNotification('Terjadi kesalahan, silakan coba lagi', 'error');
    });
}

function showNotification(message, type = 'success') {
    const notification = document.getElementById('notification');
    notification.textContent = message;
    notification.style.background = type === 'error' ? '#e74c3c' : '#27ae60';
    notification.classList.add('show');
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}

function saveCartToStorage() {
    localStorage.setItem('restaurantCart', JSON.stringify(cart));
}

function loadCartFromStorage() {
    const savedCart = localStorage.getItem('restaurantCart');
    if(savedCart) {
        cart = JSON.parse(savedCart);
    }
}