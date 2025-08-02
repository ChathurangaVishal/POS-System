@extends('layouts.dashboard-layout')

@section('title', 'Update Item')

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

        .update-img {
            object-fit: cover;
            margin-right: 10px;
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
                            <h4 class="card-title">Update Item</h4>
                            <p class="card-description">Modify the details of the selected item.</p>
                        </div>
                        <div class="template-demo d-flex justify-content-end my-row1 addmanage">
                            <a href="{{ route('view.item') }}"><button type="button" class="btn btn-inverse-info btn-fw">
                                    <i class="fa fa-list" aria-hidden="true"></i> View All
                                </button></a>
                        </div>
                    </div>

                    <form action="{{ route('sa.update.item.details', $item->item_id) }}" class="forms-sample" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="input-item-fix">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" class="form-control" id="name" placeholder="Name" name="name"
                                    value="{{ $item->name }}">
                                <span class="text-danger">
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <div class="form-group">
                                <label for="image">Upload Image</label>
                                <div class="input-group">
                                    <img src="{{ asset('images/item/' . $item->image) }}" alt="image" width="80"
                                        height="80" class="update-img">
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
                                    <option value="" disabled>Select Brand Name</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->company }}"
                                            data-supplier-id="{{ $supplier->supplier_id }}"
                                            data-supplier-name="{{ $supplier->name }}"
                                            data-supplier-mobile="{{ $supplier->mobile_number }}"
                                            {{ $item->brand == $supplier->company ? 'selected' : '' }}>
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
                                    placeholder="Select a brand to view supplier" name="supplier" readonly
                                    value="{{ $item->supplier ? $item->supplier->name . ', ' . $item->supplier->mobile_number : '' }}">
                                <input type="hidden" name="supplier_id" id="supplier_id" value="{{ $item->supplier_id }}">
                                <span class="text-danger">
                                    @error('supplier_id')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>

                        
                            <div class="form-group">
                                <label for="quantity">Quantity</label>
                                <input type="number" class="form-control" id="quantity" placeholder="Quantity"
                                    name="quantity" value="{{ $item->quantity }}" min="0">
                                <span class="text-danger">
                                    @error('quantity')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                        <div class="input-item-fix">
                            <div class="form-group">
                                <label for="sales_price">Sales Price</label>
                                <input type="number" class="form-control" id="sales_price" placeholder="Sales Price"
                                    name="sales_price" value="{{ $item->sales_price }}" step="0.01" min="0">
                                <span class="text-danger">
                                    @error('sales_price')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <div class="form-group">
                                <label for="buy_price">Buy Price</label>
                                <input type="number" class="form-control" id="buy_price" placeholder="Buy Price"
                                    name="buy_price" value="{{ $item->buy_price }}" step="0.01" min="0">
                                <span class="text-danger">
                                    @error('buy_price')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <div class="form-group">
                                <label for="discount">Discount (%)</label>
                                <input type="number" class="form-control" id="discount" placeholder="Discount"
                                    name="discount" value="{{ $item->discount }}" min="0" max="100"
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
                                    <option value="" disabled>Select status</option>
                                    <option value="1" {{ $item->status == 1 ? 'selected' : '' }}>Available</option>
                                    <option value="0" {{ $item->status == 0 ? 'selected' : '' }}>Unavailable</option>
                                </select>
                                <span class="text-danger">
                                    @error('status')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>


                            <div class="form-group">
                                <label for="minimum_quantity">Minimum Quantity</label>
                                <input type="number" class="form-control" id="minimum_quantity" name="minimum_quantity"
                                    value="{{ old('minimum_quantity', $item->minimum_quantity ?? 50) }}" min="0">
                                <span class="text-danger">
                                    @error('minimum_quantity')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            
                                <div class="form-group">
                                    <label for="category_id">Category</label>
                                    <select name="category_id" id="category_id" class="form-control">
                                        <option value="" disabled>Select Category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->category_id }}"
                                                {{ $item->category_id == $category->category_id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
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
                            <textarea class="form-control" id="description" placeholder="Description" name="description" rows="4">{{ $item->description }}</textarea>
                            <span class="text-danger">
                                @error('description')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <button type="submit" class="mr-2 btn btn-primary">Update</button>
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

    <script>
        // Initialize Select2
        document.addEventListener('DOMContentLoaded', function() {
            const selects = document.querySelectorAll('#brand, #status, #category_id');
            if (typeof Select2 !== 'undefined') {
                selects.forEach(select => {
                    new Select2(select, {
                        placeholder: "Select an option",
                        allowClear: true
                    });
                });
            }
        });

        // Update file input display
        document.getElementById('image').addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.querySelector('.update-img').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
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
                clearFormFields();
                alert('All fields have been cleared.');
            }
        });

        function clearFormFields() {
            const form = document.querySelector('.forms-sample');
            form.querySelectorAll('input[type="text"], input[type="number"], input[type="hidden"]').forEach(input => {
                input.value = '';
            });
            form.querySelectorAll('select').forEach(select => {
                select.selectedIndex = 0;
            });
            const fileInput = form.querySelector('input[type="file"]');
            if (fileInput) fileInput.value = '';
            const previewImg = form.querySelector('.update-img');
            if (previewImg) previewImg.src = '{{ asset('images/placeholder.jpg') }}';
            form.querySelectorAll('textarea').forEach(textarea => {
                textarea.value = '';
            });
            document.querySelectorAll('.text-danger').forEach(el => {
                el.innerText = '';
            });
            document.getElementById('supplier').value = '';
            document.getElementById('supplier_id').value = '';
        }
    </script>
@endsection
