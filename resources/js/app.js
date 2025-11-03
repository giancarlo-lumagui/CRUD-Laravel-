import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('formData');
    const editForm = document.getElementById('editForm');
    const deleteForm = document.getElementById('deleteForm');
    const table = document.getElementById('productTable');
    const modalElAdd = document.getElementById('addProductModal');
    const modalElEdit = document.getElementById('editProductModal');
    const modalElDelete = document.getElementById('deleteProductModal');
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const addProd = bootstrap.Modal.getOrCreateInstance(modalElAdd);
    const editProd = bootstrap.Modal.getOrCreateInstance(modalElEdit);
    const deleteProd = bootstrap.Modal.getOrCreateInstance(modalElDelete);

    loadProducts();

    async function loadProducts() {
        try {
            const res = await fetch('/products/data');
            const data = await res.json();

            if (!data.success || !data.products.length) {
                table.innerHTML = `<tr> <td colspan="3" class="text-center"> No products found </td> </tr>`;
            }

            table.innerHTML = data.products.map(product => `
                <tr data-id="${product.id}">
                    <td>${product.name}</td>
                    <td>${product.quantity}</td>
                    <td>
                        <button class="btn btn-sm btn-warning edit-btn">Edit</button>
                        <button class="btn btn-sm btn-danger delete-btn">Delete</button>
                    </td>
                </tr>
                `)
        } catch (error) {
            console.error('Failed to connect to the database');
        }

        table.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', e => {
                const id = e.target.closest('tr').dataset.id;
                deleteModal(id);
            })
        })

        table.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', e => {
                const id = e.target.closest('tr').dataset.id;
                editProduct(id);
            })
        })
    }

    function deleteModal(id) {
        deleteProd.show();

        deleteForm.onsubmit = async e => {
            try {
                e.preventDefault();
                const response = await fetch(`/products/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                })

                if (response.ok) {
                    loadProducts();
                } else {
                    console.error("Failed to delete product");
                }
            } catch (error) {
                console.error("Error", error);
            }d
        }

        document.getElementById('noBtn').onclick = e => {
            deleteProd.hide();
        }
    }

    async function editProduct(id) {
        const res = await fetch(`/products/${id}`);
        const data = await res.json();

        document.getElementById('editName').value = data.product.name;
        document.getElementById('editQuantity').value = data.product.quantity;

        editProd.show();

        try {
            document.getElementById('editForm').onsubmit = async e => {
                e.preventDefault();

                const name = document.getElementById('editName').value
                const quantity = document.getElementById('editQuantity').value

                const response = await fetch(`/products/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify({ name, quantity })
                });

                if (!response.ok) {
                    console.error("Failed to update product");
                    return;
                }

                editProd.hide();
                loadProducts();
            }
        } catch (error) {
            console.error("Error: ", error);
        }
    }
})