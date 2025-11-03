@extends('layouts.default')

@section('header')
    <button class="btn btn-outline-primary m-2" data-bs-toggle="modal" data-bs-target="#addProductModal">
        <bi class="bi bi-plus"></bi>
        Add product
    </button>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-secondary">Logout</button>
    </form>
@endsection

@section('main')


    <h1>Products</h1>


    <!-- Modal for adding products -->
     <div class="modal fade" id="addProductModal" aria-labelledby="addProdcutModalLabel" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Add product</h3>
                    <button class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                </div>
                <div class="modal-body">
                    <form id="formData">
                        <div class="mb-3">
                            <label for="name" class="form-label">Product Name: </label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Type product name...">
                        </div>
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Product Quantity: </label>
                            <input type="number" id="quantity" name="quantity" class="form-control" placeholder="Type product quantity...">
                        </div>
                        <button type="submit" class="btn btn-outline-success">Submit</button>
                    </form>
                </div>
            </div>
        </div>
     </div>

    <!-- Modal for editing products -->
     <div class="modal fade" id="editProductModal" aria-labelledby="editProdcutModalLabel" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Edit product</h3>
                    <button class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" name="" id="editId">
                        <div class="mb-3">
                            <label for="name" class="form-label">Product Name: </label>
                            <input type="text" id="editName" name="name" class="form-control" placeholder="Type product name...">
                        </div>
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Product Quantity: </label>
                            <input type="number" id="editQuantity" name="quantity" class="form-control" placeholder="Type product quantity...">
                        </div>
                        <button type="submit" class="btn btn-outline-success">Submit</button>
                    </form>
                </div>
            </div>
        </div>
     </div>

         <!-- Modal for delete confirmation -->
     <div class="modal fade" id="deleteProductModal" aria-labelledby="deleteProdcutModalLabel" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                </div>
                <div class="modal-body">
                    <form id="deleteForm">
                        @csrf
                        <input type="hidden" name="id" id="id">
                        <h5 class="text-center">Are you sure you want to delete this product?</h5>
                        <div class="btns d-flex align-items-center justify-content-center gap-2">
                            <button id="yesBtn" class="btn btn-outline-danger">Yes</button>
                            <button type="click" id="noBtn" class="btn btn-outline-secondary">No</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
     </div>


     <!-- table for showing products -->

     <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Product Quantity</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="productTable">

        </tbody>
     </table>


  
@endsection