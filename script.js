document.addEventListener('DOMContentLoaded', () => {
    const donatedList = document.getElementById('donated-list');
    const searchInput = document.getElementById('search-input');
    const searchButton = document.getElementById('search-button');
  
    // Example data for testing
    const donatedItems = [
      { name: "John Doe", email: "john@example.com", amount: 50, itemType: "clothes", itemDescription: "Winter jackets" },
      { name: "Jane Smith", email: "jane@example.com", amount: 20, itemType: "food", itemDescription: "Canned goods" },
      { name: "Mike Johnson", email: "mike@example.com", amount: 30, itemType: "books", itemDescription: "Children's books" }
    ];
  
    // Store the example data in localStorage for testing
    localStorage.setItem('donatedItems', JSON.stringify(donatedItems));
  
    // Retrieve donated items from localStorage
    const storedItems = JSON.parse(localStorage.getItem('donatedItems')) || [];
 
    // Function to display items
    function displayItems(items) {
      donatedList.innerHTML = '';
      items.forEach(item => {
        const listItem = document.createElement('li');
        listItem.textContent = `Name: ${item.name}, Email: ${item.email}, Amount: ${item.amount}, Item Type: ${item.itemType}, Item Description: ${item.itemDescription}`;
        donatedList.appendChild(listItem);
      });
    }
  
    // Function to filter items based on itemType
    function filterItems(query) {
      return storedItems.filter(item => item.itemType.toLowerCase().includes(query));
    }
  
    // Event listener for the search button
    searchButton.addEventListener('click', () => {
      const query = searchInput.value.toLowerCase();
      const filteredItems = filterItems(query);
      displayItems(filteredItems);
    });
  
    // Display all items on initial load
    displayItems(storedItems);
  });
  