$(document).ready(function() {
    // Load businesses on page load
    loadBusinesses();
    
    // Initialize star rating in modal
  function initRating() {
    $('#starRating').raty({
        half: true,
        starType: 'i',
        starOn: 'fas fa-star text-warning',
        starOff: 'far fa-star text-warning',
        starHalf: 'fas fa-star-half-alt text-warning',
        target: '#ratingValue',
        targetKeep: true,
        targetType: 'number'
    });
}


    
    // Load businesses via AJAX
    function loadBusinesses() {
        $.ajax({
            url: 'core/get_businesses.php',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    displayBusinesses(response.data);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading businesses:', error);
                alert('Error loading businesses. Please refresh the page.');
            }
        });
    }
    
    // Display businesses in table with Sr. No column
    function displayBusinesses(businesses) {
        let html = '';
        if (businesses.length === 0) {
            html = '<tr><td colspan="8" class="text-center">No businesses found</td></tr>';
        } else {
            // Use forEach with index to generate Sr. No
            businesses.forEach(function(business, index) {
                let srNo = index + 1; // Generate sequential number starting from 1
                let avgRating = business.avg_rating || 0;
                
                html += '<tr data-id="' + business.id + '">';
                html += '<td class="text-center">' + srNo + '</td>'; // Sr. No column
                html += '<td>' + business.id + '</td>';
                html += '<td>' + escapeHtml(business.name) + '</td>';
                html += '<td>' + escapeHtml(business.address || '') + '</td>';
                html += '<td>' + escapeHtml(business.phone || '') + '</td>';
                html += '<td>' + escapeHtml(business.email || '') + '</td>';
                html += '<td>';
                html += '<button class="btn btn-sm btn-info edit-btn me-1" data-id="' + business.id + '"><i class="fas fa-edit"></i></button>';
                html += '<button class="btn btn-sm btn-danger delete-btn" data-id="' + business.id + '"><i class="fas fa-trash"></i></button>';
                html += '</td>';
                html += '<td><div class="rating-stars" data-score="' + avgRating + '"></div></td>';
                html += '</tr>';
            });
        }
        
        $('#businessTableBody').html(html);
        
        // Initialize Raty for average ratings
        $('.rating-stars').each(function() {
            $(this).raty({
                half: true,
                readOnly: true,
                starType: 'i',
                starOn: 'fas fa-star text-warning',
                starOff: 'far fa-star text-warning',
                starHalf: 'fas fa-star-half-alt text-warning',
                score: $(this).data('score'),
                hints: ['bad', 'poor', 'regular', 'good', 'gorgeous']
            });
            
            // Add click handler to open rating modal
            $(this).on('click', function() {
                let businessId = $(this).closest('tr').data('id');
                openRatingModal(businessId);
            });
        });
    }
    
    // Helper function to escape HTML
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // Open rating modal
    function openRatingModal(businessId) {
        $('#ratingBusinessId').val(businessId);
        $('#userName, #userEmail, #userPhone').val('');
        
        // Reset rating
        $('#starRating').raty('destroy');
        initRating();
        
        $('#ratingModal').modal('show');
    }
    
    // Initialize rating on modal show
    $('#ratingModal').on('shown.bs.modal', function() {
        initRating();
    });
    
    // Save Business
    $('#saveBusinessBtn').click(function() {
        let formData = $('#businessForm').serialize();
        let isEdit = $('#businessId').val() !== '';
        let url = isEdit ? 'core/update_business.php' : 'core/add_business.php';
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#businessModal').modal('hide');
                    $('#businessForm')[0].reset();
                    loadBusinesses();
                    alert(response.message);
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Error processing request. Please try again.');
            }
        });
    });
    
    // Edit Business
    $(document).on('click', '.edit-btn', function() {
        let id = $(this).data('id');
        
        $.ajax({
            url: 'core/edit_business.php',
            type: 'POST',
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // console.log(response);
                    $('#businessId').val(response.data.id);
                    $('#businessName').val(response.data.name);
                    $('#businessAddress').val(response.data.address);
                    $('#businessPhone').val(response.data.phone);
                    $('#businessEmail').val(response.data.email);
                    
                    $('#businessModalTitle').text('Edit Business');
                    $('#businessModal').modal('show');
                } else {
                    alert('Error: ' + response.message);
                }
            }
        });
    });
    
    // Delete Business
    let deleteId = null;
    
    $(document).on('click', '.delete-btn', function() {
        deleteId = $(this).data('id');
        $('#deleteModal').modal('show');
    });
    
    $('#confirmDeleteBtn').click(function() {
        if (deleteId) {
            $.ajax({
                url: 'core/delete_business.php',
                type: 'POST',
                data: { id: deleteId },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#deleteModal').modal('hide');
                        loadBusinesses();
                        alert(response.message);
                    } else {
                        alert('Error: ' + response.message);
                    }
                }
            });
        }
    });
    
    // Submit Rating
    $('#submitRatingBtn').click(function() {
        let formData = $('#ratingForm').serialize();
        
        if (!$('#ratingValue').val()) {
            alert('Please select a rating');
            return;
        }
        
        $.ajax({
            url: 'core/submit_rating.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#ratingModal').modal('hide');
                    $('#ratingForm')[0].reset();
                    loadBusinesses(); // Reload to update average rating
                    alert(response.message);
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Error submitting rating. Please try again.');
            }
        });
    });
    
    // Reset modal on close
    $('#businessModal').on('hidden.bs.modal', function() {
        $('#businessForm')[0].reset();
        $('#businessId').val('');
        $('#businessModalTitle').text('Add New Business');
    });
    
    $('#ratingModal').on('hidden.bs.modal', function() {
        $('#ratingForm')[0].reset();
        $('#starRating').raty('destroy');
    });
});