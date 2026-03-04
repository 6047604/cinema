class Filter {

    constructor() {
        this.searchInput = document.getElementById("search");
        this.cards = document.querySelectorAll(".movie-card");
        this.genres = document.querySelectorAll('.genre');

        this.addEvents();
    }

    addEvents() {
        this.searchInput.addEventListener("keyup", () => this.applyFilter());
    }

    applyFilter() {
        const searchValue = this.searchInput.value.toLowerCase();

        this.genres.forEach(genre => {

         
            const text = genre.textContent.toLowerCase();

            if (text.includes(searchValue)) {
                genre.parentElement.style.display = "";
            } else {
                genre.parentElement.style.display = "none";
            }
        });
    }
}

const filter = new Filter();
