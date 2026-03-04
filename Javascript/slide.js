import Movies from './classes.js';

let movies = JSON.parse(localStorage.getItem('films'));

let slide = document.getElementsByClassName("info")[0];
let next = document.getElementById("next");
let prev = document.getElementById("prev");

let nummer = 0;

//check of er films zijn
if (!movies || movies.length === 0) {
    slide.innerHTML = "<p>Geen films gevonden</p>";
} else {
    showMovie();
}

// next
next.addEventListener('click', () => {
    nummer++;
    if (nummer >= movies.length) {
        nummer = 0;
    }
    showMovie();
});

// prev
prev.addEventListener('click', () => {
    nummer--;
    if (nummer < 0) {
        nummer = movies.length - 1;
    }
    showMovie();
});

// laat info zien
function showMovie() {
    const film = movies[nummer];

    slide.innerHTML = `
        <h2>${film.Naam}</h2>
        <img src="${film.Image}" alt="${film.Naam}">
        <p><strong>Genre:</strong> ${film.Genre}</p>
        `
    }