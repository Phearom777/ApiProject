$(document).ready(function () {
    //Category Select 2
    $(".size-color").select2();

    //Append Value for remove post
    $("#remove-post-key").click(function () {
        var postId = $(this).attr("data-value");
        $("#remove-val").val(postId);
    });

    //Delete Category
    $(document).on("click", "#delete_category", function () {
        const id = $(this).attr("data-id");
        $("#category_id").val(id);
        $("#modal_delete_category").modal("show");
    });
    //Delete COLOR
    $(document).on("click", "#delete_color", function () {
        const id = $(this).attr("data-id");
        $("#color_id").val(id);
        $("#modal_delete_color").modal("show");
    });
    //Delete Size
    $(document).on("click", "#delete_size", function () {
        const id = $(this).attr("data-id");
        $("#size_id").val(id);
        $("#modal_delete_size").modal("show");
    });
    //Delete Logo
    $(document).on("click", "#delete_logo", function () {
        const id = $(this).attr("data-id");
        $("#logo_id").val(id);
        $("#modal_delete_logo").modal("show");
    });
    //Delete Product
    $(document).on("click", "#delete_product", function () {
        const id = $(this).attr("data-id");
        $("#product_id").val(id);
        $("#modal_delete_product").modal("show");
    });
    //Delete news
    $(document).on("click", "#delete_news", function () {
        const id = $(this).attr("data-id");
        $("#news_id").val(id);
        $("#modal_delete_news").modal("show");
    });
    //Delete Banner
    $(document).on("click", "#delete_banner", function () {
        const id = $(this).attr("data-id");
        $("#banner_id").val(id);
        $("#modal_delete_banner").modal("show");
    });
    //Delete Order
    $(document).on("click", "#delete_order", function () {
        const id = $(this).attr("data-id");
        $("#order_id").val(id);
        $("#modal_delete_order").modal("show");
    });
// auto change price when select product 
$('#product-select').on('change', function () {
        var price = $(this).find(':selected').data('price');
        $('#product-price').val(price);
    });

    
});
