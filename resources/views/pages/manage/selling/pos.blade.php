@extends('layouts.dashboard-layout')

@section('title', 'POS')

@section('styles')
    <style>
        .payment-section {
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 5px;
            height: 100%;
        }

        .input-group {
            margin-bottom: 10px;
        }

        .form-group label {
            font-weight: 600;
            margin-bottom: 5px;
            display: block;
        }

        .payment-input {
            font-size: 2rem;
            font-weight: bold;
            height: 45px;
        }

        .error-text {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 5px;
            display: block;
        }

        .points-info {
            color: #28a745;
            font-size: 0.875rem;
            margin-top: 5px;
        }
    </style>
@endsection

@section('content')
    @if (Auth::guard('web')->check() && in_array(Auth::guard('web')->user()->is_role, [0, 1]))
        <div class="input-item-fix">
            <form id="posForm" action="{{ route('pos.store') }}" method="POST">
                @csrf
                <div class="col-md-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="input-item-fix">
                                <div>
                                    <h4 class="card-title">Point of Sale</h4>
                                    <p class="card-description">Process customer transactions</p>
                                </div>
                                <div class="input-item-fix">
                                    <div class="form-group">
                                        <label for="customer_mobile">Customer Mobile</label>
                                        <input type="text" class="form-control" id="customer_mobile"
                                            name="customer_mobile" placeholder="Customer Mobile">
                                        <span class="error-text customer-error"></span>
                                        <span class="points-info customer-points"></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="customer_name">Customer Name</label>
                                        <input type="text" class="form-control" id="customer_name" name="customer_name"
                                            placeholder="Customer Name" disabled>
                                        <input type="hidden" id="customer_id" name="customer_id">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="barcode">Barcode</label>
                                <input type="text" class="form-control" id="barcode" placeholder="Enter Barcode">
                            </div>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">No.</th>
                                        <th scope="col">Product</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Discount (%)</th>
                                        <th scope="col">Total</th>
                                        <th scope="col">
                                            <button type="button" class="btn btn-success btn-icon btn-sm add_more">
                                                <i class="bi bi-cart-plus"></i>
                                            </button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="addMoreProduct">
                                    <tr>
                                        <th scope="row">1</th>
                                        <td>
                                            <select name="product_id[]" class="form-control product_id dropfix" >
                                                <option value="">Select Product</option>
                                                @foreach ($items as $item)
                                                    @foreach ($item->barcodes as $barcode)
                                                        <option data-price="{{ $item->sales_price }}"
                                                            data-discount="{{ $item->discount }}"
                                                            data-quantity="{{ $item->quantity }}"
                                                            data-barcode="{{ $barcode->code }}"
                                                            value="{{ $item->item_id }}">
                                                            {{ $item->name }} (Stock: {{ $item->quantity }})
                                                        </option>
                                                    @endforeach
                                                @endforeach
                                            </select>
                                            <small class="text-danger available-quantity"></small>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control quantity" name="quantity[]"
                                                min="1" required>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control price" name="price[]" readonly>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control discount" name="discount[]"
                                                min="0" max="100">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control total_amount" name="total_amount[]"
                                                readonly>
                                        </td>
                                        <td>
                                            <button type="button"
                                                class="btn btn-danger btn-rounded btn-icon delete btn-sm">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="card-header">
                                            <h3 class="mb-3"><b>TOTAL: Rs.<span class="total">0.00</span></b></h3>
                                        </div>
                                        <label>Payment Method</label>
                                        <select class="form-control payment_method" name="payment_method" >
                                            <option value="cash">Cash</option>
                                            <option value="card">Card</option>
                                            <option value="mixed">Mixed Payment</option>
                                        </select>
                                        <div id="mixedPayment" style="display: none;" class="mt-3">
                                            <div class="form-group">
                                                <label>Second Payment Method (Optional)</label>
                                                <select class="form-control payment_method_2" name="payment_method_2">
                                                    <option value="">Select Method</option>
                                                    <option value="cash">Cash</option>
                                                    <option value="card">Card</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Second Payment Amount</label>
                                                <input type="number" class="form-control paid_amount_2"
                                                    name="paid_amount_2" step="0.01" min="0">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="payment-section">
                                        <div class="form-group">
                                            <label for="paid_amount" id="paid_amount_label">Payment Amount</label>
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input type="number" class="form-control paid_amount payment-input"
                                                    id="paid_amount" name="paid_amount" step="0.01" min="0"
                                                    >
                                            </div>
                                        </div>
                                        <div class="mt-3 form-group">
                                            <label for="balance">Change Due</label>
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input type="number" class="form-control balance payment-input"
                                                    id="balance" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                                        <i class="bi bi-save"></i> Complete Sale
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-success btn-lg btn-block print-receipt"
                                        disabled>
                                        <i class="bi bi-printer"></i> Print Receipt
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    @else
        @include('pages.error.404')
    @endif
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('.product_id').select2();
            updatePaymentLabels();
        });

        // Add more product row
        $('.add_more').on('click', function() {
            var productOptions = $('.product_id').first().html();
            var numberOfRows = $('.addMoreProduct tr').length + 1;
            var tr = '<tr>' +
                '<th scope="row">' + numberOfRows + '</th>' +
                '<td><select class="form-control product_id dropfix" name="product_id[]" required>' +
                productOptions +
                '</select><small class="text-danger available-quantity"></small></td>' +
                '<td><input type="number" class="form-control quantity" name="quantity[]" min="1" required></td>' +
                '<td><input type="number" class="form-control price" name="price[]" readonly></td>' +
                '<td><input type="number" class="form-control discount" name="discount[]" min="0" max="100"></td>' +
                '<td><input type="number" class="form-control total_amount" name="total_amount[]" readonly></td>' +
                '<td><button type="button" class="btn btn-danger btn-rounded btn-icon delete btn-sm"><i class="bi bi-x-circle"></i></button></td>' +
                '</tr>';
            $('.addMoreProduct').append(tr);
            $('.addMoreProduct tr:last .product_id').select2();
            calculateTotal();
        });

        // Remove product row
        // $(document).on('click', '.delete', function() {
        //     $(this).closest('tr').remove();
        //     updateRowNumbers();
        //     calculateTotal();
        // });
        // Remove product row
        $(document).on('click', '.delete', function() {
            $(this).closest('tr').remove();
            updateRowNumbers();
            // Reindex inputs to avoid gaps
            $('.addMoreProduct tr').each(function(index) {
                $(this).find('select, input').each(function() {
                    var name = $(this).attr('name');
                    if (name && name.includes('[]')) {
                        $(this).attr('name', name.replace(/\[\d*\]/, `[${index}]`));
                    }
                });
            });
            calculateTotal();
        });

        // Update row numbers
        function updateRowNumbers() {
            $('.addMoreProduct tr').each(function(index) {
                $(this).find('th:first').text(index + 1);
            });
        }

        // Customer mobile lookup
        $('#customer_mobile').on('blur', function() {
            var mobile = $(this).val().trim();
            if (mobile.length >= 7) {
                $.ajax({
                    url: '/api/customer/lookup',
                    method: 'GET',
                    data: {
                        mobile: mobile
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#customer_name').val(response.customer.name);
                            $('#customer_id').val(response.customer.customer_id);
                            $('.customer-error').text('');
                            $('.customer-points').text('Points: ' + response.customer.point);
                        } else {
                            $('#customer_name').val('');
                            $('#customer_id').val('');
                            $('.customer-error').text('Customer not found');
                            $('.customer-points').text('');
                        }
                    },
                    error: function() {
                        $('#customer_name').val('');
                        $('#customer_id').val('');
                        $('.customer-error').text('Error looking up customer');
                        $('.customer-points').text('');
                    }
                });
            } else {
                $('#customer_name').val('');
                $('#customer_id').val('');
                $('.customer-error').text('Enter a valid mobile number');
                $('.customer-points').text('');
            }
        });

        // Barcode scanning
        $('#barcode').on('keyup', function(e) {
            if (e.key === 'Enter') {
                var barcode = $(this).val().trim();
                if (barcode.length > 0) {
                    $.ajax({
                        url: '/api/barcode/lookup',
                        method: 'GET',
                        data: {
                            code: barcode
                        },
                        success: function(response) {
                            if (response.success) {
                                $('.add_more').trigger('click');
                                var newRow = $('.addMoreProduct tr:last');
                                newRow.find('.product_id').val(response.item.item_id).trigger('change');
                                newRow.find('.quantity').focus().select();
                                $('#barcode').val('');
                            } else {
                                alert('Product not found with this barcode');
                                $('#barcode').val('').focus();
                            }
                        },
                        error: function() {
                            alert('Error looking up barcode');
                            $('#barcode').val('').focus();
                        }
                    });
                }
            }
        });

        // Product selection handler
        $(document).on('change', '.product_id', function() {
            var tr = $(this).closest('tr');
            var selectedOption = $(this).find('option:selected');
            var price = parseFloat(selectedOption.data('price')) || 0;
            var discount = parseFloat(selectedOption.data('discount')) || 0;
            var availableQty = parseInt(selectedOption.data('quantity')) || 0;

            tr.find('.price').val(price.toFixed(2));
            tr.find('.discount').val(discount);
            tr.find('.available-quantity').text(`Available: ${availableQty}`);
            tr.find('.quantity').attr('max', availableQty).val(1);

            calculateRowTotal(tr);
        });

        // Quantity/discount change handler
        $(document).on('keyup change', '.quantity, .discount', function() {
            var tr = $(this).closest('tr');
            calculateRowTotal(tr);
        });

        // Calculate row total
        function calculateRowTotal(tr) {
            var price = parseFloat(tr.find('.price').val()) || 0;
            var quantity = parseInt(tr.find('.quantity').val()) || 0;
            var discount = parseFloat(tr.find('.discount').val()) || 0;
            var availableQty = parseInt(tr.find('.product_id option:selected').data('quantity')) || 0;

            if (quantity > availableQty) {
                tr.find('.quantity').val(availableQty);
                quantity = availableQty;
                alert(`Only ${availableQty} items available in stock`);
            }

            var total = (price * quantity) * (1 - (discount / 100));
            tr.find('.total_amount').val(total.toFixed(2));
            calculateTotal();
        }

        // Calculate grand total
        function calculateTotal() {
            var total = 0;
            $('.total_amount').each(function() {
                total += parseFloat($(this).val()) || 0;
            });
            $('.total').html(total.toFixed(2));
            calculateBalance();
        }

        // Payment amount handler
        $('#paid_amount, .paid_amount_2').on('keyup change', function() {
            calculateBalance();
        });

        // Mixed payment toggle and label update
        $('.payment_method, .payment_method_2').on('change', function() {
            if ($('.payment_method').val() === 'mixed') {
                $('#mixedPayment').show();
            } else {
                $('#mixedPayment').hide();
                $('.paid_amount_2').val('');
                $('.payment_method_2').val('');
            }
            updatePaymentLabels();
            calculateBalance();
        });

        // Update payment amount labels
        function updatePaymentLabels() {
            var method1 = $('.payment_method').val();
            var method2 = $('.payment_method_2').val();
            if (method1 === 'cash') {
                $('#paid_amount_label').text('Cash Amount');
            } else if (method1 === 'card') {
                $('#paid_amount_label').text('Card Amount');
            } else {
                $('#paid_amount_label').text('First Payment Amount');
            }
        }

        // Calculate balance
        function calculateBalance() {
            var total = parseFloat($('.total').html()) || 0;
            var paid = parseFloat($('#paid_amount').val()) || 0;
            var paid2 = parseFloat($('.paid_amount_2').val()) || 0;
            var balance = (paid + paid2) - total;
            $('.balance').val(balance.toFixed(2));
            $('.print-receipt').prop('disabled', balance < 0);
        }

        // Form submission
        // $('#posForm').on('submit', function(e) {
        //     e.preventDefault();
        //     var balance = parseFloat($('.balance').val()) || 0;
        //     if (balance < 0) {
        //         alert('Payment amount is less than total');
        //         return;
        //     }
        //     var method1 = $('.payment_method').val();
        //     var method2 = $('.payment_method_2').val();
        //     if (method1 === 'mixed' && method2 && method1 === method2) {
        //         alert('Second payment method must be different from the first.');
        //         return;
        //     }
        //     $.ajax({
        //         url: $(this).attr('action'),
        //         method: 'POST',
        //         data: $(this).serialize(),
        //         success: function(response) {
        //             if (response.success) {
        //                 var total = parseFloat($('.total').html()) || 0;
        //                 var pointsEarned = Math.floor(total / 500);
        //                 alert('Transaction completed successfully. Points earned: ' + pointsEarned);
        //                 $('.print-receipt').data('transaction', response.order_id).prop('disabled', false);
        //                 $('#posForm')[0].reset();
        //                 $('.addMoreProduct tr:gt(0)').remove();
        //                 $('.addMoreProduct tr:first').find('.product_id').val('').trigger('change');
        //                 $('.total').html('0.00');
        //                 $('.balance').val('');
        //                 $('.customer-error').text('');
        //                 $('.customer-points').text('');
        //                 $('#mixedPayment').hide();
        //                 $('.payment_method_2').val('');
        //                 updatePaymentLabels();
        //             } else {
        //                 alert('Error: ' + response.message);
        //             }
        //         },
        //         error: function(xhr) {
        //             alert('Error: ' + (xhr.responseJSON.message || 'Transaction failed'));
        //         }
        //     });
        // });

        // Form submission
        // $('#posForm').on('submit', function(e) {
        //     e.preventDefault();
        //     var balance = parseFloat($('.balance').val()) || 0;
        //     if (balance < 0) {
        //         alert('Payment amount is less than total');
        //         return;
        //     }
        //     var method1 = $('.payment_method').val();
        //     var method2 = $('.payment_method_2').val();
        //     if (method1 === 'mixed' && method2 && method1 === method2) {
        //         alert('Second payment method must be different from the first.');
        //         return;
        //     }
        //     // Validate total_amount inputs
        //     var valid = true;
        //     $('.total_amount').each(function() {
        //         var value = parseFloat($(this).val());
        //         if (isNaN(value) || value < 0) {
        //             valid = false;
        //             alert('Invalid total amount for one or more items.');
        //             return false; // Break loop
        //         }
        //     });
        //     if (!valid) return;

        //     $.ajax({
        //         url: $(this).attr('action'),
        //         method: 'POST',
        //         data: $(this).serialize(),
        //         success: function(response) {
        //             if (response.success) {
        //                 var total = parseFloat($('.total').html()) || 0;
        //                 var pointsEarned = Math.floor(total / 500);
        //                 alert('Transaction completed successfully. Points earned: ' + pointsEarned);
        //                 $('.print-receipt').data('transaction', response.order_id).prop('disabled',
        //                     false);
        //                 $('#posForm')[0].reset();
        //                 $('.addMoreProduct tr:gt(0)').remove();
        //                 $('.addMoreProduct tr:first').find('.product_id').val('').trigger('change');
        //                 $('.total').html('0.00');
        //                 $('.balance').val('');
        //                 $('.customer-error').text('');
        //                 $('.customer-points').text('');
        //                 $('#mixedPayment').hide();
        //                 $('.payment_method_2').val('');
        //                 updatePaymentLabels();
        //             } else {
        //                 alert('Error: ' + response.message);
        //             }
        //         },
        //         error: function(xhr) {
        //           //  alert('Error: ' + (xhr.responseJSON.message || 'Transaction failed'));
        //         }
        //     });
        // });


        // Print receipt handler
        $('.print-receipt').on('click', function() {
            if ($(this).prop('disabled')) {
                alert('Please complete the sale before printing a receipt.');
                return;
            }
            var transactionId = $(this).data('transaction');
            if (transactionId) {
                window.open('/pos/receipt/' + transactionId, '_blank');
            }
        });
    </script>
@endsection
