<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Just For You 💕</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;500&display=swap" rel="stylesheet">

<style>

body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ffd6ec, #d6f0ff);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

/* Main Card */
.container {
    width: 90%;
    max-width: 800px;
    background: rgba(255,255,255,0.6);
    backdrop-filter: blur(15px);
    border-radius: 25px;
    padding: 30px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    text-align: center;
}

/* Title */
h1 {
    font-family: 'Playfair Display', serif;
    color: #ff4d88;
    margin-bottom: 10px;
}

/* Navigation */
.nav button {
    border: none;
    background: white;
    padding: 10px 18px;
    margin: 5px;
    border-radius: 20px;
    cursor: pointer;
    font-weight: 500;
    transition: 0.3s;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.nav button:hover {
    background: #ff4d88;
    color: white;
    transform: scale(1.08);
}

/* Sections */
.section {
    display: none;
    margin-top: 20px;
    animation: fade 0.4s ease-in-out;
}

.active {
    display: block;
}

@keyframes fade {
    from {opacity: 0; transform: translateY(10px);}
    to {opacity: 1; transform: translateY(0);}
}

/* Love Letter */
.letter {
    font-family: 'Playfair Display', serif;
    font-size: 18px;
    color: #444;
    line-height: 1.6;
}

/* Notes */
.note {
    background: #fff0f7;
    padding: 12px;
    border-radius: 15px;
    margin: 10px 0;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
}

/* Gallery */
.gallery.active {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 10px;
}

.gallery img {
    width: 100%;
    border-radius: 15px;
    transition: 0.3s;
    cursor: pointer;
}

.gallery img:hover {
    transform: scale(1.05);
}

/* Lightbox */
.lightbox {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.9);
    z-index: 1000;
    justify-content: center;
    align-items: center;
}

.lightbox-content {
    max-width: 90%;
    max-height: 90%;
}

.lightbox-content img {
    max-width: 100%;
    max-height: 100%;
    border-radius: 10px;
}

/* Music */
audio {
    margin-top: 15px;
}

</style>
</head>

<body>

<div class="container">
    <h1>Made With Love 💖</h1>

    <div class="nav">
        <button onclick="showSection('letter')">💌 Love Letter</button>
        <button onclick="showSection('notes')">📝 Notes</button>
        <button onclick="showSection('gallery')">📸 Gallery</button>
        <button onclick="showSection('music')">🎵 Music</button>
    </div>

    <!-- LOVE LETTER -->
    <div id="letter" class="section active">
        <div class="letter">
            <h2>My Dearest 💕</h2>
            From the moment you came into my life, everything felt brighter.
            Your smile is my favorite view, your laugh is my favorite sound.
            I made this little space just to remind you how important you are to me.
            No matter what happens, I will always appreciate you.
        </div>
    </div>

    <!-- NOTES -->
    <div id="notes" class="section">
        <div class="note">🌷 You are my comfort person.</div>
        <div class="note">🌷 I admire your strength.</div>
        <div class="note">🌷 You make ordinary days special.</div>
        <div class="note">🌷 I'm grateful for you every day.</div>
    </div>

    <!-- GALLERY -->
    <div id="gallery" class="section gallery">
        <img src="4.jpg" alt="Gallery Image 1" onclick="openLightbox(this.src, this.alt)">
        <img src="2.jpg" alt="Gallery Image 2" onclick="openLightbox(this.src, this.alt)">
        <img src="3.jpg" alt="Gallery Image 3" onclick="openLightbox(this.src, this.alt)">
        <img src="2.png" alt="Gallery Image 4" onclick="openLightbox(this.src, this.alt)">
    </div>
    
    <!-- Lightbox -->
    <div id="lightbox" class="lightbox" onclick="closeLightbox()">
        <div class="lightbox-content">
            <img id="lightbox-img" src="" alt="Enlarged view">
        </div>
    </div>

    <!-- MUSIC -->
    <div id="music" class="section">
        <h2>Our Song 🎶</h2>
        <audio controls>
            <source src="song.mp3" type="audio/mpeg">
            Your browser does not support the audio element.
        </audio>
    </div>

</div>

<script>
function showSection(id) {
    const sections = document.querySelectorAll('.section');
    sections.forEach(section => {
        section.classList.remove('active');
    });
    document.getElementById(id).classList.add('active');
}

function openLightbox(imageSrc, imageAlt) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    
    lightboxImg.src = imageSrc;
    lightboxImg.alt = imageAlt;
    lightbox.style.display = 'flex';
    
    // Prevent body scroll when lightbox is open
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.style.display = 'none';
    
    // Re-enable body scroll when lightbox is closed
    document.body.style.overflow = 'auto';
}

// Close lightbox when pressing ESC key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeLightbox();
    }
});
</script>

</body>
</html>