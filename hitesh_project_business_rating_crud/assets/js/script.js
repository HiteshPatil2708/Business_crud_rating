
$(document).ready(function () {

    loadBusinesses();

    function loadBusinesses() {
        $.get("ajax/get_business.php", function (data) {
            $("#businessTable").html(data);
            $('.rating-display').raty({
                readOnly: true,
                half: true,
                starOn: 'https://cdnjs.cloudflare.com/ajax/libs/raty/3.1.1/images/star-on.png',
                starOff: 'https://cdnjs.cloudflare.com/ajax/libs/raty/3.1.1/images/star-off.png',
                starHalf: 'https://cdnjs.cloudflare.com/ajax/libs/raty/3.1.1/images/star-half.png',
                score: function () { return $(this).attr("data-score"); }
            });

        });

    }

    $("#businessForm").submit(function (e) {
        e.preventDefault();
        $.post("ajax/add_business.php", $(this).serialize(), function (res) {
            if (res.trim() === "exists") {
                alert("Email or phone already exists");
                return;
            }
            document.activeElement.blur();
            $("#businessModal").modal("hide");
            $("#businessForm")[0].reset();
            loadBusinesses();
        });
    });

    $(document).on("click", ".delete", function () {
        if (!confirm("Delete business?")) return;
        var id = $(this).data("id");
        $.post("ajax/delete_business.php", { id: id }, function () {
            loadBusinesses();
        });
    });


    $(document).on("click", ".edit", function () {
        var id = $(this).data("id");
        $.post("ajax/get_single_business.php", { id: id }, function (data) {
            var d = JSON.parse(data);
            $("#edit_id").val(d.id);
            $("#edit_name").val(d.name);
            $("#edit_address").val(d.address);
            $("#edit_phone").val(d.phone);
            $("#edit_email").val(d.email);
            $("#editBusinessModal").modal("show");
        });
    });


    $("#editBusinessForm").submit(function (e) {
        e.preventDefault();
        $.post("ajax/update_business.php", $(this).serialize(), function () {
            $("#editBusinessModal").modal("hide");
            loadBusinesses();
        });
    });


    $(document).on("click", ".rate", function () {
        var id = $(this).data("id");
        $("#rating_business_id").val(id);
        // clear previous stars
        $('#userRating').raty('destroy');
        $('#userRating').empty();
        $('#userRating').raty({
            half: true,
            starOn: 'https://cdnjs.cloudflare.com/ajax/libs/raty/3.1.1/images/star-on.png',
            starOff: 'https://cdnjs.cloudflare.com/ajax/libs/raty/3.1.1/images/star-off.png',
            starHalf: 'https://cdnjs.cloudflare.com/ajax/libs/raty/3.1.1/images/star-half.png',
            click: function (score) {
                $("#rating_value").val(score);
            }
        });
        $("#ratingModal").modal("show");
    });


    $("#ratingForm").submit(function (e) {
        e.preventDefault();
        $.post("ajax/save_rating.php", $(this).serialize(), function () {
            $("#ratingModal").modal("hide");
            loadBusinesses();
        });
    });

});
