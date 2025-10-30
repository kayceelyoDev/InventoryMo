document.addEventListener('DOMContentLoaded', function() {
    const sortableHeaders = document.querySelectorAll('.sortable');
    let currentSort = { column: null, direction: 'asc' };

    sortableHeaders.forEach(header => {
        header.style.cursor = 'pointer';
        header.addEventListener('click', function() {
            const sortColumn = this.dataset.sort;
            sortTable(sortColumn);
            updateSortIcons(this, sortColumn);
        });
    });

    function sortTable(column) {
        const tbody = document.getElementById('productTable');
        const rows = Array.from(tbody.querySelectorAll('tr')).filter(row => !row.classList.contains('text-center')); // Exclude empty state row

        if (rows.length === 0) return;

        // Determine sort direction
        if (currentSort.column === column) {
            currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
        } else {
            currentSort.column = column;
            currentSort.direction = 'asc';
        }

        // Sort rows
        rows.sort((a, b) => {
            let aValue, bValue;

            switch (column) {
                case 'index':
                    aValue = parseInt(a.querySelector('td[data-sort-value]').dataset.sortValue);
                    bValue = parseInt(b.querySelector('td[data-sort-value]').dataset.sortValue);
                    break;
                case 'name':
                    aValue = a.dataset.name.toLowerCase();
                    bValue = b.dataset.name.toLowerCase();
                    break;
                case 'category':
                    aValue = a.dataset.category.toLowerCase();
                    bValue = b.dataset.category.toLowerCase();
                    break;
                case 'price':
                    aValue = parseFloat(a.dataset.price);
                    bValue = parseFloat(b.dataset.price);
                    break;
                case 'stock':
                    aValue = parseInt(a.dataset.stock);
                    bValue = parseInt(b.dataset.stock);
                    break;
                case 'date':
                    aValue = parseInt(a.dataset.date);
                    bValue = parseInt(b.dataset.date);
                    break;
                default:
                    return 0;
            }

            if (aValue < bValue) return currentSort.direction === 'asc' ? -1 : 1;
            if (aValue > bValue) return currentSort.direction === 'asc' ? 1 : -1;
            return 0;
        });

        // Reorder rows in the table
        rows.forEach(row => tbody.appendChild(row));
    }

    function updateSortIcons(clickedHeader, column) {
        // Reset all icons
        sortableHeaders.forEach(header => {
            const icon = header.querySelector('i');
            if (icon) {
                icon.className = 'fa-solid fa-sort ms-1 text-muted';
            }
        });

        // Update clicked header icon
        const icon = clickedHeader.querySelector('i');
        if (icon) {
            if (currentSort.column === column) {
                icon.className = currentSort.direction === 'asc' 
                    ? 'fa-solid fa-sort-up ms-1 text-primary' 
                    : 'fa-solid fa-sort-down ms-1 text-primary';
            } else {
                icon.className = 'fa-solid fa-sort ms-1 text-muted';
            }
        }
    }
});

// Your existing filtering code
document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById('searchInput');
  const categoryFilter = document.getElementById('categoryFilter');
  const dateFilter = document.getElementById('dateFilter');
  const productTable = document.getElementById('productTable');

  if (!searchInput || !categoryFilter || !dateFilter || !productTable) return;

  function filterProducts() {
    const allRows = Array.from(productTable.querySelectorAll('tr'));
    const searchTerm = searchInput.value.toLowerCase().trim();
    const selectedCategory = categoryFilter.value;
    const selectedDate = dateFilter.value;
    const now = new Date();

    allRows.forEach(row => {
      const name = row.cells[1].textContent.toLowerCase().trim();
      const category = row.cells[2].textContent;
      const dateAdded = new Date(row.dataset.date || row.cells[5].textContent);

      let matchesSearch = name.includes(searchTerm);
      let matchesCategory = selectedCategory === "All" || category === selectedCategory;
      let matchesDate = true;

      if (selectedDate === "Week") {
        const oneWeekAgo = new Date();
        oneWeekAgo.setDate(now.getDate() - 7);
        matchesDate = dateAdded >= oneWeekAgo;
      } else if (selectedDate === "Month") {
        const oneMonthAgo = new Date();
        oneMonthAgo.setMonth(now.getMonth() - 1);
        matchesDate = dateAdded >= oneMonthAgo;
      } else if (selectedDate === "3Months") {
        const threeMonthsAgo = new Date();
        threeMonthsAgo.setMonth(now.getMonth() - 3);
        matchesDate = dateAdded >= threeMonthsAgo;
      } else if (selectedDate === "Year") {
        matchesDate = dateAdded.getFullYear() === now.getFullYear();
      }

      row.style.display = (matchesSearch && matchesCategory && matchesDate) ? '' : 'none';
    });
  }

  function debounce(func, delay = 200) {
    let timeout;
    return (...args) => {
      clearTimeout(timeout);
      timeout = setTimeout(() => func.apply(this, args), delay);
    };
  }

  searchInput.addEventListener('input', debounce(filterProducts));
  categoryFilter.addEventListener('change', filterProducts);
  dateFilter.addEventListener('change', filterProducts);

});''