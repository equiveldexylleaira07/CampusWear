function filterMerchandise() {
    const val = document.getElementById('merchSearch').value.toLowerCase();
    document.querySelectorAll('.merch-item').forEach(el => {
        const name = el.querySelector('.merch-name').innerText.toLowerCase();
        el.classList.toggle('hidden', !name.includes(val));
    });
}

function applyCategory(cat, element = null) {
    document.querySelectorAll('.pill-btn').forEach(b => b.classList.remove('active'));
    
    if (element) {
        element.classList.add('active');
    } else if (event && event.target) {
        event.target.classList.add('active');
    }
    
    document.querySelectorAll('.merch-item').forEach(el => {
        if (cat === 'all') {
            el.classList.remove('hidden');
        } else if (cat === 'fav') {
            el.classList.toggle('hidden', el.getAttribute('data-fav') !== 'true');
        } else {
            const type = el.getAttribute('data-type');
            const category = el.getAttribute('data-category');
            el.classList.toggle('hidden', type !== cat && category !== cat);
        }
    });
}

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

const leadTimes = [
    { key: 'tote bag', minDays: 7, maxDays: 7 },
    { key: 't-shirt', minDays: 14, maxDays: 14 },
    { key: 'backpack', minDays: 30, maxDays: 30 },
    { key: 'laptop stickers', minDays: 3, maxDays: 3 },
    { key: 'polo shirt', minDays: 7, maxDays: 7 },
    { key: 'journal', minDays: 7, maxDays: 7 },
    { key: 'cap', minDays: 14, maxDays: 14 },
    { key: 'hoodie', minDays: 1, maxDays: 30 },
    { key: 'notebook set', minDays: 14, maxDays: 14 },
    { key: 'notebook', minDays: 7, maxDays: 7 },
    { key: 'dance bag', minDays: 1, maxDays: 30 },
    { key: 'pin set', minDays: 21, maxDays: 21 },
    { key: 'flash drive', minDays: 14, maxDays: 21 },
    { key: 'sweatshirt', minDays: 14, maxDays: 14 },
    { key: 'writing set', minDays: 14, maxDays: 14 },
    { key: 'polo', minDays: 14, maxDays: 14 },
    { key: 'planner', minDays: 14, maxDays: 14 },
    { key: 'tool kit', minDays: 14, maxDays: 21 },
    { key: 'theatrical mask', minDays: 14, maxDays: 14 }
];

function getLeadTime(name) {
    const lowerName = name.toLowerCase();
    for (const item of leadTimes) {
        if (lowerName.includes(item.key)) return item;
    }
    return { minDays: 7, maxDays: 7 };
}

function updatePickupEstimate() {
    const estimateEl = document.getElementById('pickupEstimate');
    if (!estimateEl || !currentPurchaseData || !currentPurchaseData.name) return;

    const lead = getLeadTime(currentPurchaseData.name);
    const now = new Date();
    const minDate = new Date(now.getTime() + lead.minDays * 24 * 60 * 60 * 1000);
    const maxDate = new Date(now.getTime() + lead.maxDays * 24 * 60 * 60 * 1000);

    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    if (lead.minDays === lead.maxDays) {
        estimateEl.innerText = `Estimated pick-up: ${minDate.toLocaleDateString(undefined, options)} at COMSOC Office, New Building, 3rd Floor, Room 304.`;
    } else {
        estimateEl.innerText = `Estimated pick-up: between ${minDate.toLocaleDateString(undefined, options)} and ${maxDate.toLocaleDateString(undefined, options)} at COMSOC Office, New Building, 3rd Floor, Room 304.`;
    }
}

function openPurchaseModal(id, name, price, stock, orgName) {
    currentPurchaseData = { id, name, price, stock, orgName: orgName || '', isISCMember: false };
    document.getElementById('purchaseMerchName').innerText = name;
    document.getElementById('purchasePrice').innerText = '₱' + price.toFixed(2);
    document.getElementById('purchaseQuantity').max = stock;
    document.getElementById('purchaseQuantity').value = 1;
    document.getElementById('stockInfo').innerText = stock + ' available';
    document.getElementById('discountRow').classList.add('d-none');

    const pickupSelect = document.getElementById('pickupLocation');
    if (pickupSelect) pickupSelect.value = 'COMSOC Office, New Building, 3rd Floor, Room 304';
    updatePickupEstimate();
    
    const iscSection = document.getElementById('iscDiscountSection');
    const iscApplied = document.getElementById('iscDiscountApplied');
    const iscNotMember = document.getElementById('iscNotMember');

    if (iscApplied) iscApplied.classList.add('d-none');
    if (iscNotMember) iscNotMember.classList.add('d-none');

    if (orgName && orgName.toLowerCase() === 'isc') {
        if (iscSection) iscSection.classList.remove('d-none');
        checkISCMembership();
    } else {
        if (iscSection) iscSection.classList.add('d-none');
        currentPurchaseData.isISCMember = false;
        updatePurchaseTotal();
    }
    
    document.getElementById('proceedToPayBtn').classList.remove('hidden');
    document.getElementById('paypal-button-container').classList.add('hidden');
    document.getElementById('paypal-button-container').innerHTML = '';
    
    new bootstrap.Modal(document.getElementById('purchaseModal')).show();
}

function checkISCMembership() {
    const iscSection = document.getElementById('iscDiscountSection');
    const iscApplied = document.getElementById('iscDiscountApplied');
    const iscNotMember = document.getElementById('iscNotMember');

    if (!userEmail || typeof userEmail === 'undefined') {
        currentPurchaseData.isISCMember = false;
        if (iscSection) iscSection.classList.remove('d-none');
        if (iscApplied) iscApplied.classList.add('d-none');
        if (iscNotMember) iscNotMember.classList.remove('d-none');
        updatePurchaseTotal();
        return;
    }

    fetch('api/isc.php?action=check_member&email=' + encodeURIComponent(userEmail))
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success' && data.is_member) {
            currentPurchaseData.isISCMember = true;
            if (iscSection) iscSection.classList.remove('d-none');
            if (iscApplied) iscApplied.classList.remove('d-none');
            if (iscNotMember) iscNotMember.classList.add('d-none');
        } else {
            currentPurchaseData.isISCMember = false;
            if (iscSection) iscSection.classList.remove('d-none');
            if (iscApplied) iscApplied.classList.add('d-none');
            if (iscNotMember) iscNotMember.classList.remove('d-none');
        }
        updatePurchaseTotal();
    })
    .catch(error => {
        console.error('Error checking ISC membership:', error);
        currentPurchaseData.isISCMember = false;
        if (iscSection) iscSection.classList.remove('d-none');
        if (iscApplied) iscApplied.classList.add('d-none');
        if (iscNotMember) iscNotMember.classList.remove('d-none');
        updatePurchaseTotal();
    });
}

function closePurchaseModal() {
    bootstrap.Modal.getInstance(document.getElementById('purchaseModal')).hide();
}

function updatePurchaseTotal() {
    const qty = parseInt(document.getElementById('purchaseQuantity').value) || 1;
    const price = currentPurchaseData.price;
    let total = qty * price;
    let discount = 0;
    
    if (currentPurchaseData.isISCMember && 
        currentPurchaseData.orgName && 
        currentPurchaseData.orgName.toLowerCase() === 'isc') {
        discount = total * 0.10;
        total = total - discount;
        document.getElementById('discountRow').classList.remove('d-none');
        document.getElementById('discountAmount').innerText = '-₱' + discount.toFixed(2);
    } else {
        document.getElementById('discountRow').classList.add('d-none');
    }
    
    document.getElementById('purchaseQtyDisplay').innerText = qty;
    document.getElementById('purchaseTotal').innerText = '₱' + total.toFixed(2);
    currentPriceNumeric = total;
    currentPurchaseData.discount = discount;
}

function unlockPayPal() {
    document.getElementById('proceedToPayBtn').classList.add('hidden');
    document.getElementById('paypal-button-container').classList.remove('hidden');
    renderPayPalButtons();
}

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
                const orderID = data.orderID;
                const payer = details.payer;
                const transaction = details.purchase_units[0].payments.captures[0];
                finalizePurchaseWithPayPal(orderID, transaction.id, details);
            });
        },
        onCancel: function(data) {
            alert('Payment cancelled. You can try again.');
        },
        onError: function(err) {
            console.error('PayPal Error:', err);
            alert('Payment error. Please try again.');
            document.getElementById('proceedToPayBtn').classList.remove('hidden');
            document.getElementById('paypal-button-container').classList.add('hidden');
        }
    }).render('#paypal-button-container');
}

function finalizePurchaseWithPayPal(orderID, transactionID, paypalDetails) {
    const qty = parseInt(document.getElementById('purchaseQuantity').value) || 1;
    const pickup = document.getElementById('pickupLocation').value || 'COMSOC Office, New Building, 3rd Floor, Room 304';
    const discount = currentPurchaseData.discount || 0;
    
    const formData = new FormData();
    formData.append('orderID', orderID);
    formData.append('merch_id', currentPurchaseData.id);
    formData.append('quantity', qty);
    formData.append('shipping_address', pickup);
    formData.append('total_amount', currentPriceNumeric);
    formData.append('discount', discount);
    
    const paypalContainer = document.getElementById('paypal-button-container');
    paypalContainer.innerHTML = '<div class="text-center p-3"><i class="fas fa-spinner fa-spin fa-2x" style="color: var(--primary-color);"></i><p class="mt-2">Processing payment...</p></div>';
    
    fetch('api/paypal_verify.php?action=verify', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            paypalContainer.innerHTML = '<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>Payment successful! Your order has been placed.</div>';
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('purchaseModal')).hide();
                window.location.reload();
            }, 2000);
        } else {
            paypalContainer.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>' + data.message + '</div>';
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

function openHistory() {
    new bootstrap.Modal(document.getElementById('historyModal')).show();
}

function toggleAI() {
    document.getElementById('aiWindow').classList.toggle('active');
}

function askAI() {
    if (typeof askAIEnhanced === 'function' && typeof merchandiseData !== 'undefined') {
        askAIEnhanced();
    } else {
        const input = document.getElementById('aiInput');
        const chat = document.getElementById('chatContent');
        const userText = input.value.trim();
        
        if (!userText) return;
        
        chat.innerHTML += `<div style="background: var(--primary-color); color: white; padding: 0.75rem; border-radius: 1rem; margin-left: auto; font-size: 0.875rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 0.5rem; max-width:85%">${userText}</div>`;
        input.value = '';
        
        setTimeout(() => {
            let response = '';
            const query = userText.toLowerCase();
            
            const matches = merchandiseData.filter(m => 
                m.name.toLowerCase().includes(query) || 
                m.description.toLowerCase().includes(query) ||
                m.org_name.toLowerCase().includes(query)
            );

            // Special handling for "cap" / "caps" requests: list all caps
            if ((query.includes('cap') || query.includes('caps')) && merchandiseData.length) {
                const capItems = merchandiseData.filter(m => m.name.toLowerCase().includes('cap'));
                if (capItems.length > 0) {
                    response = 'Available caps:\n' + capItems.map(item => {
                        return `• <strong>${item.name}</strong> (${item.org_name}) - ₱${item.price} | Stock: ${item.stock}`;
                    }).join('<br>');
                }
            }
            
            if (!response) {
                if (matches.length === 1) {
                    const m = matches[0];
                    response = `**${m.name}** from ${m.org_name} - ${m.description} Price: **₱${m.price}**. Stock: ${m.stock} available.`;
                } else if (matches.length > 1) {
                    response = 'I found these items:<br>' + matches.slice(0, 6).map(m => `• <strong>${m.name}</strong> (${m.org_name}) - ₱${m.price} | Stock: ${m.stock}`).join('<br>');
                } else if (query.includes('organization') || query.includes('org')) {
                    const orgs = [...new Set(merchandiseData.map(m => m.org_name))];
                    response = `We have merchandise from ${orgs.length} organizations: ${orgs.slice(0, 8).join(', ')} and more!`;
                } else if (query.includes('price') || query.includes('cost')) {
                    response = 'Our merchandise prices range from ₱150 to ₱850. You can filter by organization to see specific items and prices!';
                } else {
                    response = 'I can help you find merchandise by name, organization, or price. Try asking about specific items like "AFBA polo", "ISC hoodie", or just type the item name like "cap".';
                }
            }
            
            chat.innerHTML += `<div class="bg-white p-3 rounded-4 border small shadow-sm me-auto mb-2" style="max-width:85%">${response.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')}</div>`;
            chat.scrollTop = chat.scrollHeight;
        }, 400);
    }
}
