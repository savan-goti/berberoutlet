<script src="{{asset('assets/js/jquery.validate.js')}}"></script>

<script src="{{asset('assets/user/js/counter.js')}}"></script>

<script src="{{asset('assets/admin/libs/sweetalert2/sweetalert2.min.js')}}"></script>

<script>
    $(document).delegate('#offcanvas','click', function (){
        var target = $(this).attr('data-bs-target');
        $(target).addClass('active');
    });
    $(document).delegate('#closeOffcanvas','click', function (){
        $(this).closest('.offcanvas').removeClass('active');
    });

    $(document).delegate('.addToCartBtn', 'click', function (e){
        e.preventDefault();
        var el = $(this);
        var id = $(this).data('id');
        var price = $(this).data('price');
        var image = $(this).data('image');

        var tassels = $('input[name=tassels]:checked').val();
        var is_pile = $('input[name=is_pile]:checked').val();
        console.log(tassels);
        $.ajax({
            url: "{{ route('add.to.cart') }}",
            type: "POST",
            data: {
                id: id,
                price: price,
                image: image,
                tassels: tassels,
                is_pile: is_pile,
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: "JSON",
            beforeSend: function () {
                el.attr('disabled', true);
                el.addClass('opacity-60');
                $("#addToCartBtnSpinner").show();
            },
            success: function (result) {
                sendSuccess(result.message);
                $('.total-cart-product').html(result.data.total_product);
            },
            error: function (xhr) {
                let data = xhr.responseJSON;
                if (data.hasOwnProperty('error')) {
                } else if (data.hasOwnProperty('message')) {
                    actionError(xhr, data.message)
                } else {
                    actionError(xhr);
                }
            },
            complete: function () {
                el.attr('disabled', false);
                el.removeClass('opacity-60');
                $("#addToCartBtnSpinner").hide();
            },
        });
    });

    $(document).delegate('.cartModalBtn','click', function (){
        $.ajax({
            url: "{{ route('cart.modal') }}",
            method: "GET",
            data: {
                _token: '{{ csrf_token() }}',
            },
            dataType: "TEXT",
            success: function (result) {
                $('.cartModalList').html(result);
                updateSubtotal();
            }
        });
    });

    $(document).delegate('.remove-cart-item','click', function (){
        var el = $(this);
        var id = $(this).data('id');
        $.ajax({
            url: "{{ route('remove.from.cart') }}",
            method: "DELETE",
            data: {
                _token: '{{ csrf_token() }}',
                id: id
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: "JSON",
            beforeSend: function () {
                el.attr('disabled', true);
            },
            success: function (result) {
                sendSuccess(result.message);
                $('.total-cart-product').html(result.data.total_product);
            },
            error: function (xhr) {
                let data = xhr.responseJSON;
                if (data.hasOwnProperty('error')) {
                } else if (data.hasOwnProperty('message')) {
                    actionError(xhr, data.message)
                } else {
                    actionError(xhr);
                }
            },
            complete: function () {
                el.attr('disabled', false);
                el.closest('.cart-modal-item').remove();
                updateSubtotal();
                el.closest('.cart-list-item').remove();
                cartSubtotal();
            },
        });
    });

    $(document).delegate('.quantity-btn', 'click', function (e){
        var el = $(this);
        var id = $(this).data('id');
        let quantityElement = this.parentNode.querySelector('.quantity');
        let priceElement = this.parentNode.parentNode.querySelector('.price');

        let quantity = parseInt(quantityElement.textContent);
        let pricePerItem = parseFloat($(this).closest('.cart-counter').find('.price').val()); // Fixed price per item

        if (this.getAttribute('data-action') === "increase") {
            quantity++;
        } else if (this.getAttribute('data-action') === "decrease" && quantity > 1) {
            quantity--;
        }

        // Update quantity
        quantityElement.textContent = quantity;

        // Update total price
        let totalPrice = quantity * pricePerItem;
        $(this).closest('.cart-counter').find('.cart-item-modal-price').html(`${totalPrice.toFixed(2)}`);

        $.ajax({
            url: "{{ route('cart.update') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                id:id,
                quantity:quantity,
            },
            dataType: "TEXT",
            success: function (result) {

            }
        });

        updateSubtotal();
    });

    $(document).delegate('.cart-quantity-btn', 'click', function (e){
        var el = $(this);
        var id = $(this).data('id');
        let quantityElement = this.parentNode.querySelector('.quantity');
        let priceElement = this.parentNode.parentNode.querySelector('.price');

        let quantity = parseInt(quantityElement.textContent);
        let pricePerItem = parseFloat($(this).closest('.cart-counter').find('.price').val()); // Fixed price per item

        if (this.getAttribute('data-action') === "increase") {
            quantity++;
        } else if (this.getAttribute('data-action') === "decrease" && quantity > 1) {
            quantity--;
        }

        // Update quantity
        quantityElement.textContent = quantity;

        // Update total price
        let totalPrice = quantity * pricePerItem;
        $(this).closest('.cart-counter').find('.cart-item-price').html(`${totalPrice.toFixed(2)}`);

        $.ajax({
            url: "{{ route('cart.update') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                id:id,
                quantity:quantity,
            },
            dataType: "TEXT",
            success: function (result) {

            }
        });
        cartSubtotal();
    });

</script>
