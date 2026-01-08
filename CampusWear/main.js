// Main JavaScript for CampusWear

// Filter merchandise by search
function filterMerchandise() {
    const val = document.getElementById('merchSearch').value.toLowerCase();
    document.querySelectorAll('.merch-item').forEach(el => {
        const name = el.querySelector('.merch-name').innerText.toLowerCase();
        el.classList.toggle('hidden', !name.includes(val));
    });
}

// Apply category filter
function applyCategory(cat) {
    document.querySelectorAll('.pill-btn').forEach(b => b.classList.remove('active'));
    event?.target?.classList.add('active');
    
    document.querySelectorAll('.merch-item').forEach(el => {
        if (cat === 'all') {
            el.classList.remove('hidden');
        } else if (cat === 'fav') {
            el.classList.toggle('hidden', el.getAttribute('data-fav') !== 'true');
        } else {
            el.classList.toggle('hidden', el.getAttribute('data-type') !== cat);
        }
    });
}

// Toggle favorite
function toggleFavorite(merchId, btn) {
    const formData = new FormData();
    formData.append('merch_id', merchId);
    
    fetch('api/favorites.php?action=toggle', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            const item = btn.closest('.merch-item');
            item.setAttribute('data-fav', data.favorited);
            btn.classList.toggle('active', data.favorited);
        }
    });
}

// Load favorites
function loadFavorites() {
    fetch('api/favorites.php?action=list')
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            data.data.forEach(fav => {
                const item = document.querySelector(`[data-merch-id="${fav.id}"]`);
                if (item) {
                    item.setAttribute('data-fav', 'true');
                    const btn = item.querySelector('.star-fav');
                    if (btn) btn.classList.add('active');
                }
            });
        }
    });
}

// Open purchase modal
function openPurchaseModal(id, name, price, stock) {
    currentPurchaseData = { id, name, price, stock };
    document.getElementById('purchaseMerchName').innerText = name;
    document.getElementById('purchasePrice').innerText = '₱' + price.toFixed(2);
    document.getElementById('purchaseQuantity').max = stock;
    document.getElementById('purchaseQuantity').value = 1;
    document.getElementById('stockInfo').innerText = stock + ' available';
    document.getElementById('shippingAddress').value = '';
    updatePurchaseTotal();
    
    document.getElementById('proceedToPayBtn').classList.remove('hidden');
    document.getElementById('paypal-button-container').classList.add('hidden');
    document.getElementById('paypal-button-container').innerHTML = '';
    
    new bootstrap.Modal(document.getElementById('purchaseModal')).show();
}

// Close purchase modal
function closePurchaseModal() {
    bootstrap.Modal.getInstance(document.getElementById('purchaseModal')).hide();
}

// Update purchase total
function updatePurchaseTotal() {
    const qty = parseInt(document.getElementById('purchaseQuantity').value) || 1;
    const price = currentPurchaseData.price;
    const total = qty * price;
    
    document.getElementById('purchaseQtyDisplay').innerText = qty;
    document.getElementById('purchaseTotal').innerText = '₱' + total.toFixed(2);
    currentPriceNumeric = total;
}

// Unlock PayPal
function unlockPayPal() {
    const address = document.getElementById('shippingAddress').value.trim();
    if (!address) {
        alert('Please enter your shipping address');
        return;
    }
    
    document.getElementById('proceedToPayBtn').classList.add('hidden');
    document.getElementById('paypal-button-container').classList.remove('hidden');
    renderPayPalButtons();
}

// Render PayPal buttons
function renderPayPalButtons() {
    document.getElementById('paypal-button-container').innerHTML = '';
    
    paypal.Buttons({
        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: currentPriceNumeric.toFixed(2),
                        currency_code: 'PHP'
                    },
                    description: 'CampusWear - ' + currentPurchaseData.name
                }]
            });
        },
        onApprove: function(data, actions) {
            return actions.order.capture().then(function(details) {
                // Store order ID and payment details
                const orderID = data.orderID;
                const payer = details.payer;
                const transaction = details.purchase_units[0].payments.captures[0];
                
                // Finalize purchase with PayPal verification
                finalizePurchaseWithPayPal(orderID, transaction.id, details);
            });
        },
        onCancel: function(data) {
            alert('Payment cancelled. You can try again.');
        },
        onError: function(err) {
            console.error('PayPal Error:', err);
            alert('Payment error. Please try again.');
            // Reset UI
            document.getElementById('proceedToPayBtn').classList.remove('hidden');
            document.getElementById('paypal-button-container').classList.add('hidden');
        }
    }).render('#paypal-button-container');
}

// Finalize purchase with PayPal verification
function finalizePurchaseWithPayPal(orderID, transactionID, paypalDetails) {
    const qty = parseInt(document.getElementById('purchaseQuantity').value) || 1;
    const address = document.getElementById('shippingAddress').value;
    const discount = currentPurchaseData.discount || 0;
    
    const formData = new FormData();
    formData.append('orderID', orderID);
    formData.append('merch_id', currentPurchaseData.id);
    formData.append('quantity', qty);
    formData.append('shipping_address', address);
    formData.append('total_amount', currentPriceNumeric);
    formData.append('discount', discount);
    
    // Show loading state
    const paypalContainer = document.getElementById('paypal-button-container');
    paypalContainer.innerHTML = '<div class="text-center p-3"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><p class="mt-2">Processing payment...</p></div>';
    
    fetch('api/paypal_verify.php?action=verify', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            // Show success message
            paypalContainer.innerHTML = '<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>Payment successful! Your order has been placed.</div>';
            
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('purchaseModal')).hide();
                window.location.reload();
            }, 2000);
        } else {
            paypalContainer.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>' + data.message + '</div>';
            // Reset to allow retry
            setTimeout(() => {
                document.getElementById('proceedToPayBtn').classList.remove('hidden');
                document.getElementById('paypal-button-container').classList.add('hidden');
                document.getElementById('paypal-button-container').innerHTML = '';
            }, 3000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        paypalContainer.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>An error occurred. Please try again.</div>';
        setTimeout(() => {
            document.getElementById('proceedToPayBtn').classList.remove('hidden');
            document.getElementById('paypal-button-container').classList.add('hidden');
            document.getElementById('paypal-button-container').innerHTML = '';
        }, 3000);
    });
}

// Delete purchase history
function deleteHistory(id) {
    if (!confirm('Remove this purchase from your history?')) return;
    
    const formData = new FormData();
    formData.append('id', id);
    
    fetch('api/purchases.php?action=delete', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            document.getElementById('card-' + id).remove();
            if (document.querySelectorAll('.history-card').length === 0) {
                document.getElementById('histBody').innerHTML = '<div class="text-center py-5 text-muted">No purchases found.</div>';
            }
        }
    });
}

// Open history modal
function openHistory() {
    new bootstrap.Modal(document.getElementById('historyModal')).show();
}

// Toggle AI window
function toggleAI() {
    document.getElementById('aiWindow').classList.toggle('active');
}

// Ask AI
function askAI() {
    const input = document.getElementById('aiInput');
    const chat = document.getElementById('chatContent');
    const userText = input.value.trim();
    
    if (!userText) return;
    
    chat.innerHTML += `<div class="bg-primary text-white p-3 rounded-4 ms-auto small shadow-sm mb-2" style="max-width:85%">${userText}</div>`;
    input.value = '';
    
    setTimeout(() => {
        let response = '';
        const query = userText.toLowerCase();
        
        // Search merchandise
        const foundMerch = merchandiseData.find(m => 
            m.name.toLowerCase().includes(query) || 
            m.description.toLowerCase().includes(query) ||
            m.org_name.toLowerCase().includes(query)
        );
        
        if (foundMerch) {
            response = `**${foundMerch.name}** from ${foundMerch.org_name} - ${foundMerch.description} Price: **₱${foundMerch.price}**. Stock: ${foundMerch.stock} available.`;
        } else if (query.includes('organization') || query.includes('org')) {
            const orgs = [...new Set(merchandiseData.map(m => m.org_name))];
            response = `We have merchandise from ${orgs.length} organizations: ${orgs.slice(0, 5).join(', ')} and more!`;
        } else if (query.includes('price') || query.includes('cost')) {
            response = 'Our merchandise prices range from ₱150 to ₱850. You can filter by organization to see specific items and prices!';
        } else {
            response = 'I can help you find merchandise by name, organization, or price. Try asking about specific items like "AFBA polo" or "ISC hoodie"!';
        }
        
        chat.innerHTML += `<div class="bg-white p-3 rounded-4 border small shadow-sm me-auto mb-2" style="max-width:85%">${response.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')}</div>`;
        chat.scrollTop = chat.scrollHeight;
    }, 400);
}
