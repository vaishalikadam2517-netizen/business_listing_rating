<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Listing & Rating System</title>
    
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="css/style.css">
    
    
    <style>
        .sr-no-column {
            width: 60px;
            text-align: center;
        }
        th:first-child, td:first-child {
            text-align: center;
            font-weight: 500;
        }
        
    /* Force Font Awesome stars to display */
    .rating-stars i, #starRating i {
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        font-style: normal;
        font-size: 20px;
        margin: 0 1px;
        display: inline-block;
    }
    
    .rating-stars .fa-star, 
    .rating-stars .fa-star-half-alt,
    #starRating .fa-star, 
    #starRating .fa-star-half-alt {
        color: #ffc107 !important;
    }
    
    .rating-stars .fa-star, 
    #starRating .fa-star {
        font-weight: 900;
    }
    
    .rating-stars .fa-star-half-alt,
    #starRating .fa-star-half-alt {
        font-weight: 900;
    }
    
    .rating-stars .far.fa-star,
    #starRating .far.fa-star {
        font-weight: 400;
        color: #ffc107 !important;
    }
    
    /* Fix for star container */
    .rating-stars {
        display: inline-block;
        min-width: 120px;
        cursor: pointer;
    }
    
    #starRating {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 2px;
        min-height: 40px;
    }
    
    #starRating i {
        font-size: 28px !important;
        cursor: pointer;
        transition: transform 0.2s;
    }
    
    #starRating i:hover {
        transform: scale(1.2);
    }
    
    /* Modal body fixes */
    .modal-body {
        padding: 20px;
    }
</style>
        
    
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Business Listing & Rating System</h1>
        
        
        <div class="text-end mb-3">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#businessModal">
                <i class="fas fa-plus"></i> Add New Business
            </button>
        </div>
        
       
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="businessTable">
                <thead class="table-dark">
                    <tr>
                        <th class="sr-no-column">Sr. No</th>
                        <th>ID</th>
                        <th>Business Name</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Actions</th>
                        <th>Average Rating</th>
                    </tr>
                </thead>
                <tbody id="businessTableBody">
                   
                    <tr>
                        <td colspan="8" class="text-center">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Business Modal (Add/Edit) -->
    <div class="modal fade" id="businessModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="businessModalTitle">Add New Business</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="businessForm">
                        <input type="hidden" id="businessId" name="id">
                        
                        <div class="mb-3">
                            <label for="businessName" class="form-label">Business Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="businessName" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="businessAddress" class="form-label">Address</label>
                            <textarea class="form-control" id="businessAddress" name="address" rows="2"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="businessPhone" class="form-label">Phone</label>
                            <input type="tel" class="form-control" id="businessPhone" name="phone">
                        </div>
                        
                        <div class="mb-3">
                            <label for="businessEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="businessEmail" name="email">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveBusinessBtn">Save Business</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Rating Modal -->
    <div class="modal fade" id="ratingModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Rate Business</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="ratingForm">
                        <input type="hidden" id="ratingBusinessId" name="business_id">
                        
                        <div class="mb-3">
                            <label for="userName" class="form-label">Your Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="userName" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="userEmail" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="userEmail" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="userPhone" class="form-label">Phone <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="userPhone" name="phone" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Your Rating <span class="text-danger">*</span></label>
                            <div id="starRating"></div>
                            <input type="hidden" id="ratingValue" name="rating" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="submitRatingBtn">Submit Rating</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this business? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Raty Plugin - Using correct version -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/raty/3.1.1/jquery.raty.min.js"></script>
    
    <!-- Custom JS -->
    <script src="js/script.js"></script>
</body>
</html>