<div class="container my-5">
    <div class="card shadow-lg">
        <!-- Order Status Banner -->
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h1 class="h5 mb-0">Order #123456</h1>
            <span class="badge bg-light text-success px-3 py-1 rounded-pill">Delivered</span>
        </div>

        <!-- Order Header -->
        <div class="card-body">
            <div class="row mb-4">
                <!-- Order Detail -->
                <div class="col-md-6">
                    <h2 class="h5">Order Detail</h2>
                    <p class="mb-1">Order ID: <strong>#123456</strong></p>
                    <p class="mb-1">Date: <strong>March 8, 2025</strong></p>
                    <p>Payment: <strong>Credit Card</strong></p>
                </div>

                <!-- Customer Info -->
                <div class="col-md-6 text-md-end">
                    <h3 class="h5">Customer Info</h3>
                    <p class="mb-1">Name: <strong><?= $nama ?></strong></p>
                    <p class="mb-1">Email: <strong><?= $email ?></strong></p>
                    <p>Phone: <strong>+123 456 789</strong></p>
                </div>
            </div>

            <!-- Order Items -->
            <h3 class="h5 mb-4">Order Items</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr class="table-light">
                            <th class="col-6">Product</th>
                            <th class="col-2 text-center">Quantity</th>
                            <th class="col-2 text-end">Price</th>
                            <th class="col-2 text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-danger text-white rounded-circle p-2 me-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-box" width="24" height="24" viewBox="0 0 24 24">
                                            <path d="M1 1h22v22H1z" />
                                        </svg>
                                    </div>
                                    <span>Fresh Strawberries</span>
                                </div>
                            </td>
                            <td class="text-center">2</td>
                            <td class="text-end">$18.00</td>
                            <td class="text-end">$36.00</td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle p-2 me-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-box" width="24" height="24" viewBox="0 0 24 24">
                                            <path d="M1 1h22v22H1z" />
                                        </svg>
                                    </div>
                                    <span>Lightweight Jacket</span>
                                </div>
                            </td>
                            <td class="text-center">1</td>
                            <td class="text-end">$16.00</td>
                            <td class="text-end">$16.00</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Order Summary -->
            <div class="bg-light p-4 rounded mt-4">
                <h3 class="h5 mb-3">Order Summary</h3>
                <div class="d-flex justify-content-between mb-3">
                    <span>Subtotal:</span>
                    <span><strong>$52.00</strong></span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Shipping:</span>
                    <span><strong>$5.00</strong></span>
                </div>
                <div class="border-top pt-3 mt-3">
                    <div class="d-flex justify-content-between text-dark fw-bold">
                        <span>Total:</span>
                        <span class="text-success">$57.00</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="card-footer d-flex justify-content-end gap-6">
            <button class="btn btn-outline-secondary mr-3">Download Invoice</button>
            <a href="<?= base_url('user/order') ?>">
                <button class="btn btn-primary">Return to Shop</button>
            </a>
        </div>
    </div>
</div>