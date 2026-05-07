<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WhatsApp Share</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background: #f0f4f8; font-family: Arial; padding: 15px; }
        .card-box { background: white; border-radius: 16px; padding: 20px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .card-item { background: white; border-radius: 14px; overflow: hidden; box-shadow: 0 3px 12px rgba(0,0,0,0.06); }
        .card-item img { width: 100%; height: 170px; object-fit: cover; }
        .btn-wa { background: #25D366; color: white; border: none; border-radius: 20px; padding: 8px 16px; font-weight: bold; }
        .btn-wa:hover { background: #128C7E; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <h3 class="mb-3"><i class="bi bi-whatsapp text-success"></i> WhatsApp Image Share</h3>

            <!-- Add Form -->
            <div class="card-box">
                <h5>Add New Card</h5>
                <form id="myForm">
                    <input type="text" id="title" class="form-control mb-2 rounded-pill" placeholder="Title" required>
                    <input type="url" id="link" class="form-control mb-2 rounded-pill" placeholder="https://..." value="https://mobile-otp-b4dr.onrender.com/user/book_your_seat.php" required>
                    <input type="file" id="imageFile" class="form-control mb-3 rounded-pill" accept="image/*" required>
                    <button type="submit" class="btn btn-dark rounded-pill w-100">Save Card</button>
                </form>
            </div>

            <!-- Cards List -->
            <h5>Your Cards</h5>
            <div class="row g-3" id="cardList"></div>
            <div id="noCards" class="text-center text-muted py-4">No cards yet</div>

        </div>
    </div>
</div>

<script>
    // ========== DATABASE ==========
    let db;
    const request = indexedDB.open("MyDB", 1);
    
    request.onupgradeneeded = function(e) {
        const db = e.target.result;
        if (!db.objectStoreNames.contains("cards")) {
            db.createObjectStore("cards", { keyPath: "id", autoIncrement: true });
        }
    };
    
    request.onsuccess = function(e) {
        db = e.target.result;
        loadCards();
    };
    
    request.onerror = function(e) {
        console.error("DB Error:", e.target.error);
    };

    // ========== SAVE CARD ==========
    document.getElementById('myForm').onsubmit = async function(e) {
        e.preventDefault();
        
        const title = document.getElementById('title').value.trim();
        const link = document.getElementById('link').value.trim();
        const file = document.getElementById('imageFile').files[0];
        
        if (!title || !link || !file) return alert("Fill all fields!");
        
        // Read image
        const reader = new FileReader();
        reader.onload = async function(ev) {
            const tx = db.transaction("cards", "readwrite");
            const store = tx.objectStore("cards");
            
            store.add({
                title: title,
                link: link,
                image: ev.target.result, // base64
                created: Date.now()
            });
            
            tx.oncomplete = function() {
                document.getElementById('myForm').reset();
                loadCards();
                alert("Saved!");
            };
        };
        reader.readAsDataURL(file);
    };

    // ========== LOAD CARDS ==========
    function loadCards() {
        const tx = db.transaction("cards", "readonly");
        const store = tx.objectStore("cards");
        const req = store.getAll();
        
        req.onsuccess = function() {
            const cards = req.result || [];
            cards.sort((a, b) => b.created - a.created);
            
            const container = document.getElementById('cardList');
            const noCards = document.getElementById('noCards');
            
            if (cards.length === 0) {
                container.innerHTML = '';
                noCards.style.display = 'block';
                return;
            }
            
            noCards.style.display = 'none';
            
            container.innerHTML = cards.map(card => `
                <div class="col-md-6">
                    <div class="card-item">
                        <img src="${card.image}" alt="${card.title}" onerror="this.src='https://via.placeholder.com/400x170/f8d7da/721c24?text=Image'">
                        <div class="p-3">
                            <h6>${card.title}</h6>
                            <small class="text-muted">${card.link}</small>
                            <div class="mt-2 d-flex gap-2">
                                <button class="btn btn-wa btn-sm flex-grow-1" data-id="${card.id}">
                                    <i class="bi bi-whatsapp"></i> Share
                                </button>
                                <button class="btn btn-outline-danger btn-sm" data-delete="${card.id}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
            
            // Add click events to share buttons
            document.querySelectorAll('[data-id]').forEach(btn => {
                btn.onclick = function() {
                    shareImage(parseInt(this.dataset.id));
                };
            });
            
            // Add click events to delete buttons
            document.querySelectorAll('[data-delete]').forEach(btn => {
                btn.onclick = function() {
                    deleteCard(parseInt(this.dataset.delete));
                };
            });
        };
    }

    // ========== SHARE IMAGE ==========
    async function shareImage(cardId) {
        const tx = db.transaction("cards", "readonly");
        const store = tx.objectStore("cards");
        const req = store.get(cardId);
        
        req.onsuccess = async function() {
            const card = req.result;
            
            if (!card || !card.image) {
                alert("Image not found!");
                return;
            }
            
            try {
                // Convert base64 to blob
                const response = await fetch(card.image);
                const blob = await response.blob();
                const file = new File([blob], card.title + ".jpg", { type: "image/jpeg" });
                
                // Try Web Share API (mobile)
                if (navigator.share && navigator.canShare && navigator.canShare({ files: [file] })) {
                    await navigator.share({
                        title: card.title,
                        text: card.title + '\n\n🔗 ' + card.link,
                        files: [file]
                    });
                } else {
                    // Desktop fallback
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = card.title + ".jpg";
                    a.click();
                    
                    window.open('https://wa.me/?text=' + encodeURIComponent('📌 *' + card.title + '*\n\n🔗 ' + card.link), '_blank');
                    alert("Image downloaded! Paste it (Ctrl+V) in WhatsApp.");
                }
            } catch (err) {
                console.error(err);
                window.open('https://wa.me/?text=' + encodeURIComponent('📌 *' + card.title + '*\n\n🔗 ' + card.link), '_blank');
            }
        };
    }

    // ========== DELETE CARD ==========
    function deleteCard(cardId) {
        if (!confirm("Delete this card?")) return;
        
        const tx = db.transaction("cards", "readwrite");
        const store = tx.objectStore("cards");
        store.delete(cardId);
        
        tx.oncomplete = function() {
            loadCards();
        };
    }
</script>

</body>
</html>