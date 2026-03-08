
<?php include 'config/db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Business Listing</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/raty/3.1.1/jquery.raty.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
<div class="container mt-5">
    <h3>Business Listing & Rating</h3>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#businessModal">
        Add Business
    </button>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Address</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Average Rating</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="businessTable"></tbody>
    </table>
</div>


<!-- Add Modal -->
<div class="modal fade" id="businessModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Add Business</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="businessForm">
                    <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
                    <input type="text" name="address" class="form-control mb-2" placeholder="Address">
                    <input type="text" name="phone" class="form-control mb-2" placeholder="Phone">
                    <input type="email" name="email" class="form-control mb-2" placeholder="Email">
                    <button class="btn btn-success">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Edit Modal -->
<div class="modal fade" id="editBusinessModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Edit Business</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editBusinessForm">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="text" name="name" id="edit_name" class="form-control mb-2" required>
                    <input type="text" name="address" id="edit_address" class="form-control mb-2">
                    <input type="text" name="phone" id="edit_phone" class="form-control mb-2">
                    <input type="email" name="email" id="edit_email" class="form-control mb-2">
                    <button class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Rating Modal -->
<div class="modal fade" id="ratingModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Submit Rating</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="ratingForm">
                    <input type="hidden" name="business_id" id="rating_business_id">
                    <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
                    <input type="email" name="email" class="form-control mb-2" placeholder="Email">
                    <input type="text" name="phone" class="form-control mb-2" placeholder="Phone">
                    <div id="userRating"></div>
                    <input type="hidden" name="rating" id="rating_value">
                    <button class="btn btn-success mt-3">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/script.js"></script>

</body>
</html>
