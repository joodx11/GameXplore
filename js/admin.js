function submitProductForm() {
    const formData = new FormData(document.getElementById('productForm'));
    // Append the product ID for editing; for new entries, this will be empty.
    formData.append('ProductID', document.getElementById('productId').value);
    fetch('manage_products.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log(data); // Process the response
        loadProducts(); // Reload products to reflect changes
    })
    .catch(error => console.error('Error:', error));
}

function loadProducts() {
    fetch('fetch_products.php')
    .then(response => response.json())
    .then(products => {
        const tableBody = document.getElementById('productTable').getElementsByTagName('tbody')[0];
        tableBody.innerHTML = ''; // Clear existing rows
        products.forEach(product => {
            let row = tableBody.insertRow();
            row.insertCell(0).innerHTML = product.Name;
            row.insertCell(1).innerHTML = product.Price.toFixed(2);
            row.insertCell(2).innerHTML = product.Stock;
            row.insertCell(3).innerHTML = product.Gender;
            row.insertCell(4).innerHTML = product.Picture ? `<img src="data:image/png;base64,${product.Picture}" style="width:50px; height:auto;">` : 'No Image';
            row.insertCell(5).innerHTML = `<button onclick="editProduct(${product.ProductID})">Edit</button><button onclick="deleteProduct(${product.ProductID})">Delete</button>`;
        });
    });
}


////////////////////////////////////////////////////////////////////////////////////////////
//adding product for admin

document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('productType');
    const genderSelect = document.getElementById('productGenderContainer');
    const yearSelect = document.getElementById('productYearContainer');
    const commonFields = document.getElementById('commonFields');

    function toggleFields() {
        if (typeSelect.value === 'toy') {
            genderSelect.style.display = '';
            yearSelect.style.display = '';
            commonFields.style.display = '';
        } else if (typeSelect.value === 'e-game') {
            genderSelect.style.display = '';
            yearSelect.style.display = 'none';
            commonFields.style.display = '';
            // document.getElementById('productGender').value = ''; // Set Gender to empty
            document.getElementById('productYear').value = '';   // Set Years to empty
        } else {
            genderSelect.style.display = 'none';
            yearSelect.style.display = 'none';
            commonFields.style.display = 'none';
        }
    }

    typeSelect.addEventListener('change', toggleFields);

    toggleFields(); // Call on page load to set the correct initial state
});




//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// editing product //


function editProduct(productId) {
    // Redirect to a product edit page or open an edit modal
    window.location.href = './editProduct.php?productId=' + productId;
}

function deleteProduct(productId) {
    if (confirm('Are you sure you want to delete this product?')) {
        // Send a POST request to delete the product
        fetch('./deleteProduct.php', {
            method: 'POST',
            body: JSON.stringify({ productId: productId }),
            headers: {
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Product deleted successfully!');
                location.reload(); // Reload the page to update the table
            } else {
                alert('Error deleting product: ' + data.error);
            }
        })
        .catch(error => alert('Failed to delete product: ' + error));
    }
}


/////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//// adding customer for admin /////////

document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role');
    const extraFields = document.getElementById('extraFields'); // Assuming there's an 'extraFields' section for special role-specific fields

    function toggleFields() {
        // Example: Only display extra fields if the role is 'admin'
        if (roleSelect.value === '1') { // Assuming '1' is the role ID for admins
            extraFields.style.display = '';
        } else {
            extraFields.style.display = 'none';
        }
    }

    roleSelect.addEventListener('change', toggleFields);

    toggleFields(); // Call on page load to set the correct initial state
});



/////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////// edit customer for admin /////////
function editCustomer(customerId) {
    // Redirect to a customer edit page
    window.location.href = './editCustomer.php?customerId=' + customerId;
}

function deleteCustomer(customerId) {
    if (confirm('Are you sure you want to delete this customer?')) {
        // Send a POST request to delete the customer
        fetch('./deleteCustomer.php', {
            method: 'POST',
            body: JSON.stringify({ customerId: customerId }),
            headers: {
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Customer deleted successfully!');
                location.reload(); // Reload the page to update the table
            } else {
                alert('Error deleting customer: ' + data.error);
            }
        })
        .catch(error => alert('Failed to delete customer: ' + error));
    }
}
