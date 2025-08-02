@extends('layouts.dashboard-layout')

@section('title', 'Add Item')

@section('styles')
    <style>
        .input-item-fix {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .form-group {
            flex: 1 1 45%;
            min-width: 200px;
        }

        .text-danger {
            font-size: 0.875rem;
        }

        .form-control[readonly] {
            background-color: #e9ecef;
            opacity: 1;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content')
    @if (Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 0)
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="card-body-head">
                        <div>
                            <h4 class="card-title">Item Manage</h4>
                            <p class="card-description">Fill Following Fields</p>
                        </div>
                        <div class="template-demo d-flex justify-content-end my-row1 addmanage">
                            <a href="{{ route('view.item') }}"><button type="button" class="btn btn-inverse-info btn-fw">
                                    <i class="fa fa-list" aria-hidden="true"></i> View All
                                </button></a>
                        </div>
                    </div>

                    <form action="{{ route('insert.item') }}" class="forms-sample" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="input-item-fix">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" class="form-control" id="name" placeholder="Name" name="name"
                                    value="{{ old('name') }}">
                                <span class="text-danger">
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <div class="form-group">
                                <label for="image">Upload Image</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="No file chosen" id="fileText"
                                        disabled>
                                    <button class="btn btn-secondary" type="button"
                                        onclick="document.getElementById('image').click()">Browse</button>
                                </div>
                                <input type="file" id="image" name="image" class="d-none" accept="image/*">
                                <span class="text-danger">
                                    @error('image')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>

                        <div class="input-item-fix">
                            <div class="form-group">
                                <label for="brand">Brand</label>
                                <select name="brand" id="brand" class="form-control" required>
                                    <option value="" disabled selected>Select Brand Name</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->company }}"
                                            data-supplier-id="{{ $supplier->supplier_id }}"
                                            data-supplier-name="{{ $supplier->name }}"
                                            data-supplier-mobile="{{ $supplier->mobile_number }}">
                                            {{ $supplier->company }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="text-danger">
                                    @error('brand')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <div class="form-group">
                                <label for="supplier">Supplier</label>
                                <input type="text" class="form-control" id="supplier"
                                    placeholder="Select a brand to view supplier" name="supplier" readonly>
                                <input type="hidden" name="supplier_id" id="supplier_id">
                                <span class="text-danger">
                                    @error('supplier')
                                        {{ $message }}
                                    @enderror
                                </span>
                                <span class="text-danger">
                                    @error('supplier_id')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>

                        <div class="input-item-fix">
                            <div class="form-group">
                                <label for="quantity">Quantity</label>
                                <input type="number" class="form-control" id="quantity" placeholder="Quantity"
                                    name="quantity" value="{{ old('quantity') }}" min="0">
                                <span class="text-danger">
                                    @error('quantity')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>


                        </div>

                        <div class="input-item-fix">
                            <div class="form-group">
                                <label for="sales_price">Sales Price</label>
                                <input type="number" class="form-control" id="sales_price" placeholder="Sales Price"
                                    name="sales_price" value="{{ old('sales_price') }}" step="0.01" min="0">
                                <span class="text-danger">
                                    @error('sales_price')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            <div class="form-group">
                                <label for="buy_price">Buy Price</label>
                                <input type="number" class="form-control" id="buy_price" placeholder="Buy Price"
                                    name="buy_price" value="{{ old('buy_price') }}" step="0.01" min="0">
                                <span class="text-danger">
                                    @error('buy_price')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <div class="form-group">
                                <label for="discount">Discount (%)</label>
                                <input type="number" class="form-control" id="discount" placeholder="Discount"
                                    name="discount" value="{{ old('discount') }}" min="0" max="100"
                                    step="0.01">
                                <span class="text-danger">
                                    @error('discount')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>

                        <div class="input-item-fix">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="" disabled selected>Select status</option>
                                    <option value="1">Available</option>
                                    <option value="0">Unavailable</option>
                                </select>
                                <span class="text-danger">
                                    @error('status')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <div class="form-group">
                                <label for="minimum_quantity">Minimum Quantity</label>
                                <input type="number" class="form-control" name="minimum_quantity"
                                    value="{{ old('minimum_quantity', $item->minimum_quantity ?? 50) }}">
                            </div>


                            <div class="form-group">
                                <label for="category_id">Category</label>
                                <select name="category_id" id="category_id" class="form-control">
                                    <option value="" disabled selected>Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->category_id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger">
                                    @error('category_id')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" id="description" placeholder="Description" name="description" rows="4">{{ old('description') }}</textarea>
                            <span class="text-danger">
                                @error('description')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <button type="submit" class="mr-2 btn btn-primary">Add Item</button>
                                <button type="button" class="btn btn-inverse-danger btn-fw"
                                    id="cancelButton">Clear</button>
                            </div>
                            <a class="btn btn-inverse-secondary btn-fw" href="{{ route('view.item') }}">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @else
        @include('pages.error.404')
    @endif
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    {{-- #v7: this script for upload life --}}
    <script>
        document.getElementById('image').addEventListener('change', function() {
            const fileName = this.files[0] ? this.files[0].name : 'No file chosen';
            document.getElementById('fileName').textContent = fileName;
        });
    </script>

    <!-- ✅ Validation Error Alert (show only if errors exist and not from cancel action) -->
    @if ($errors->any() || session('fail'))
        <script>
            window.addEventListener('load', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    html: `{!! implode('<br>', $errors->all()) !!}`,
                    confirmButtonColor: '#3085d6',
                });
            });
        </script>
    @endif


    <!-- ✅ Cancel Button Alert and Clear Logic -->
    <script>
        document.getElementById('cancelButton')?.addEventListener('click', function() {
            Swal.fire({
                title: "Are you sure?",
                text: "This will clear all the form fields!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, clear it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    clearFields();
                    Swal.fire({
                        title: "Cleared!",
                        text: "All fields have been cleared.",
                        icon: "success"
                    });
                }
            });
        });

        function clearFields() {
            const form = document.querySelector('form');
            form.reset();

            document.querySelectorAll(
                'input[type="text"], input[type="email"], input[type="number"], input[type="password"]').forEach(el => {
                el.value = '';
            });

            document.querySelectorAll('.text-danger').forEach(el => {
                el.innerText = '';
            });

            const fileText = document.getElementById('fileText');
            if (fileText) fileText.value = '';
        }
    </script>

    <script>
        // Initialize Select2
        document.addEventListener('DOMContentLoaded', function() {
            const brandSelect = document.getElementById('brand');
            if (typeof Select2 !== 'undefined') {
                new Select2(brandSelect, {
                    placeholder: "Select Brand Name",
                    allowClear: true
                });
            }
        });

        // Update file input display
        document.getElementById('image').addEventListener('change', function() {
            const fileText = document.getElementById('fileText');
            fileText.value = this.files[0] ? this.files[0].name : 'No file chosen';
        });

        // Brand selection handler
        document.getElementById('brand').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const supplierId = selectedOption.getAttribute('data-supplier-id') || '';
            const supplierName = selectedOption.getAttribute('data-supplier-name') || '';
            const supplierMobile = selectedOption.getAttribute('data-supplier-mobile') || '';
            const supplierInput = document.getElementById('supplier');
            const supplierIdInput = document.getElementById('supplier_id');

            if (supplierId && supplierName && supplierMobile) {
                supplierInput.value = `${supplierName}, ${supplierMobile}`;
                supplierIdInput.value = supplierId;
            } else {
                supplierInput.value = '';
                supplierIdInput.value = '';
                alert('No supplier details available for this brand');
            }
        });

        // Validation error alert
        @if ($errors->any() || session('fail'))
            alert('Validation errors:\n{!! implode('\n', $errors->all()) !!}');
        @endif

        // Cancel button alert and clear logic
        document.getElementById('cancelButton').addEventListener('click', function() {
            if (confirm('Are you sure? This will clear all the form fields!')) {
                clearFields();
                alert('All fields have been cleared.');
            }
        });

        function clearFields() {
            const form = document.querySelector('form');
            form.reset();
            document.querySelectorAll('input[type="text"], input[type="number"], input[type="hidden"], textarea').forEach(
                el => {
                    el.value = '';
                });
            document.querySelectorAll('select').forEach(el => {
                el.selectedIndex = 0;
            });
            document.querySelectorAll('.text-danger').forEach(el => {
                el.innerText = '';
            });
            document.getElementById('fileText').value = 'No file chosen';
            document.getElementById('supplier').value = '';
            document.getElementById('supplier_id').value = '';
        }
    </script>
@endsection
