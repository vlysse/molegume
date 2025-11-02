const searchBar = document.querySelector('.search-bar');
const openS = document.querySelector('.feature-search');
const closeS = document.querySelector('.closeM');

openS.addEventListener('click', () => {
    searchBar.showModal();
    searchBar.classList.toggle('down');
})

closeS.addEventListener('click', () => {
    searchBar.classList.toggle('down');
    setTimeout(() => {
        searchBar.close()
    }, 350)
})

searchBar.addEventListener('click', (e) => {
    if(e.target == searchBar) {
        searchBar.classList.toggle('down');
        setTimeout(() => {
            searchBar.close()
        }, 350)
    }
})