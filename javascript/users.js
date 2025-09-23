const searchBar = document.querySelector(
    ".nav-footer .search .search-box input"
  ),
  searchBtn = document.querySelector(
    ".nav-footer .search .search-box .btn-loop"
  );

searchBtn.onclick = () => {
  searchBar.classList.toggle("active");
  searchBar.focus();
  searchBtn.classList.toggle("active");
};
