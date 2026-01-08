// Enhanced AI Assistant for CampusWear
const aiResponses = {
    greetings: ['hello', 'hi', 'hey', 'good morning', 'good afternoon', 'good evening'],
    farewells: ['bye', 'goodbye', 'see you', 'thanks', 'thank you'],
    help: ['help', 'what can you do', 'how can you help', 'what do you do'],
    price: ['price', 'cost', 'how much', 'expensive', 'cheap', 'affordable'],
    stock: ['stock', 'available', 'in stock', 'out of stock', 'quantity'],
    organization: ['organization', 'org', 'society', 'club'],
    discount: ['discount', 'sale', 'promo', 'promotion', 'isc discount', 'member discount'],
    order: ['order', 'purchase', 'buy', 'checkout', 'cart'],
    shipping: ['shipping', 'delivery', 'address', 'when will it arrive']
};

function generateAIResponse(userText, merchandiseData) {
    const query = userText.toLowerCase().trim();
    let response = '';
    
    // Greetings
    if (aiResponses.greetings.some(g => query.includes(g))) {
        response = `Hello! 👋 I'm your CampusWear assistant. I'm here to help you find the perfect merchandise! What are you looking for today?`;
    }
    // Farewells
    else if (aiResponses.farewells.some(f => query.includes(f))) {
        response = `You're welcome! Feel free to come back if you need any help. Happy shopping! 🛍️`;
    }
    // Help
    else if (aiResponses.help.some(h => query.includes(h))) {
        response = `I can help you with:
• Finding merchandise by name, organization, or description
• Checking prices and availability
• Information about organizations
• ISC membership discounts
• Order and shipping questions
• General inquiries about our products

Just ask me anything! 😊`;
    }
    // Price queries
    else if (aiResponses.price.some(p => query.includes(p))) {
        const prices = merchandiseData.map(m => parseFloat(m.price));
        const minPrice = Math.min(...prices);
        const maxPrice = Math.max(...prices);
        response = `Our merchandise prices range from **₱${minPrice.toFixed(2)}** to **₱${maxPrice.toFixed(2)}**. 
        
You can filter by organization to see specific items and their prices. Would you like to know about a specific item?`;
    }
    // Stock queries
    else if (aiResponses.stock.some(s => query.includes(s))) {
        const inStock = merchandiseData.filter(m => m.stock > 0).length;
        const outOfStock = merchandiseData.filter(m => m.stock === 0).length;
        response = `Currently, we have **${inStock} items in stock** and **${outOfStock} items out of stock**. 
        
Each product card shows its stock status. Would you like to check a specific item's availability?`;
    }
    // Organization queries
    else if (aiResponses.organization.some(o => query.includes(o))) {
        const orgs = [...new Set(merchandiseData.map(m => m.org_name))];
        const academic = [...new Set(merchandiseData.filter(m => m.org_type === 'academic').map(m => m.org_name))];
        const nonAcademic = [...new Set(merchandiseData.filter(m => m.org_type === 'non-academic').map(m => m.org_name))];
        
        response = `We have merchandise from **${orgs.length} organizations**:
        
**Academic Organizations (${academic.length}):** ${academic.slice(0, 5).join(', ')}${academic.length > 5 ? ' and more...' : ''}

**Non-Academic Organizations (${nonAcademic.length}):** ${nonAcademic.slice(0, 5).join(', ')}${nonAcademic.length > 5 ? ' and more...' : ''}

**ISC:** Inter-School Council

Which organization's merchandise are you interested in?`;
    }
    // Discount queries
    else if (aiResponses.discount.some(d => query.includes(d))) {
        response = `Great question! 🎉 

**ISC Members** get special discounts on ISC merchandise! If you're an ISC member, you'll automatically see discounted prices when you checkout.

Not an ISC member yet? You can apply for membership during checkout, and once approved, you'll be eligible for member discounts on future purchases!

Would you like to know more about ISC membership?`;
    }
    // Order queries
    else if (aiResponses.order.some(o => query.includes(o))) {
        response = `To place an order:
1. Browse our merchandise and click "Buy Now" on any item
2. Select quantity and enter shipping address
3. Complete payment via PayPal
4. You'll receive a confirmation and your order will be processed

You can view your purchase history anytime from the navigation menu. Need help with a specific step?`;
    }
    // Shipping queries
    else if (aiResponses.shipping.some(s => query.includes(s))) {
        response = `Shipping Information:
• Please provide your complete shipping address during checkout
• Orders are typically processed within 1-2 business days
• Delivery time depends on your location
• You'll receive tracking information once your order ships

Have you already placed an order? I can help you track it!`;
    }
    // Search for specific merchandise
    else {
        const foundMerch = merchandiseData.find(m => 
            m.name.toLowerCase().includes(query) || 
            m.description.toLowerCase().includes(query) ||
            m.org_name.toLowerCase().includes(query)
        );
        
        if (foundMerch) {
            const stockStatus = foundMerch.stock > 10 ? 'In Stock' : foundMerch.stock > 0 ? `Low Stock (${foundMerch.stock} left)` : 'Out of Stock';
            response = `I found **${foundMerch.name}** from **${foundMerch.org_name}**! 🎯

**Description:** ${foundMerch.description}

**Price:** ₱${parseFloat(foundMerch.price).toFixed(2)}
**Stock Status:** ${stockStatus}
${foundMerch.size ? `**Sizes:** ${foundMerch.size}` : ''}
${foundMerch.color ? `**Colors:** ${foundMerch.color}` : ''}

Would you like to purchase this item? Just click "Buy Now" on the product card!`;
        } else {
            // Try partial matches
            const partialMatches = merchandiseData.filter(m => 
                m.name.toLowerCase().split(' ').some(word => query.includes(word)) ||
                m.org_name.toLowerCase().includes(query) ||
                query.split(' ').some(word => m.name.toLowerCase().includes(word))
            );
            
            if (partialMatches.length > 0) {
                response = `I found ${partialMatches.length} similar item(s):\n\n`;
                partialMatches.slice(0, 3).forEach(m => {
                    response += `• **${m.name}** (${m.org_name}) - ₱${parseFloat(m.price).toFixed(2)}\n`;
                });
                if (partialMatches.length > 3) {
                    response += `\n...and ${partialMatches.length - 3} more. Try searching for a specific item name!`;
                }
            } else {
                response = `I'm not sure I understand. 😊 

I can help you with:
• Finding specific merchandise (try: "AFBA polo" or "ISC hoodie")
• Organization information
• Prices and availability
• ISC membership discounts
• Ordering process

What would you like to know?`;
            }
        }
    }
    
    return response;
}

// Enhanced askAI function
function askAIEnhanced() {
    const input = document.getElementById('aiInput');
    const chat = document.getElementById('chatContent');
    const userText = input.value.trim();
    
    if (!userText) return;
    
    // Add user message
    const userMsg = document.createElement('div');
    userMsg.className = 'bg-primary text-white p-3 rounded-4 ms-auto small shadow-sm mb-2';
    userMsg.style.maxWidth = '85%';
    userMsg.textContent = userText;
    chat.appendChild(userMsg);
    input.value = '';
    chat.scrollTop = chat.scrollHeight;
    
    // Show typing indicator
    const typingId = 'typing-' + Date.now();
    const typingMsg = document.createElement('div');
    typingMsg.id = typingId;
    typingMsg.className = 'bg-white p-3 rounded-4 border small shadow-sm me-auto mb-2';
    typingMsg.style.maxWidth = '85%';
    typingMsg.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Thinking...';
    chat.appendChild(typingMsg);
    chat.scrollTop = chat.scrollHeight;
    
    // Generate response
    setTimeout(() => {
        // Ensure merchandiseData is available
        if (typeof merchandiseData === 'undefined' || !merchandiseData) {
            const aiMsg = document.createElement('div');
            aiMsg.className = 'bg-white p-3 rounded-4 border small shadow-sm me-auto mb-2';
            aiMsg.style.maxWidth = '85%';
            aiMsg.innerHTML = 'I\'m having trouble accessing the merchandise data. Please refresh the page.';
            document.getElementById(typingId).remove();
            chat.appendChild(aiMsg);
            chat.scrollTop = chat.scrollHeight;
            return;
        }
        
        const response = generateAIResponse(userText, merchandiseData);
        const aiMsg = document.createElement('div');
        aiMsg.className = 'bg-white p-3 rounded-4 border small shadow-sm me-auto mb-2';
        aiMsg.style.maxWidth = '85%';
        aiMsg.innerHTML = response.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>').replace(/\n/g, '<br>');
        
        document.getElementById(typingId).remove();
        chat.appendChild(aiMsg);
        chat.scrollTop = chat.scrollHeight;
    }, 600 + Math.random() * 400); // Random delay for natural feel
}
