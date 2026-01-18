document.addEventListener('DOMContentLoaded', () => {
    // quntity add and minus

    let plus = document.querySelector('.plus');
    let minus = document.querySelector('.minus');
    let quantity = document.querySelector('#quantity');

    if (!plus || !minus || !quantity) return;

    plus.addEventListener('click', () => {
        if (quantity.value < 10) {
            quantity.value++;
        } else {
            alert('You Cann\'t select more then 10');
        }
    })

    minus.addEventListener('click', () => {
        if (quantity.value > 1) {
            quantity.value--;
        }
    })

    // image change
    // let image1 = document.querySelector('.image1');
    // let image2 = document.querySelector('.image2');
    // let image3 = document.querySelector('.image3');
    // let image4 = document.querySelector('.image4');

    // image2.addEventListener('click', () => {
    //     let temp = image1.src
    //     image1.src = image2.src;
    //     image2.src = temp;
    // })
    // image3.addEventListener('click', () => {
    //     let temp = image1.src
    //     image1.src = image3.src;
    //     image3.src = temp;
    // })
    // image4.addEventListener('click', () => {
    //     let temp = image1.src
    //     image1.src = image4.src;
    //     image4.src = temp;
    // })



    // AJAX FETCH
    const addToCart = document.querySelector('.add-to-cart');

    if (!addToCart) return;
    addToCart.addEventListener('click', () => {
        const color = document.querySelector('input[name="color"]:checked');
        const size = document.querySelector('input[name="size"]:checked');

        if (!color || !size) {
            alert('Please select a color and size');
            return;
        }


        fetch('/cart-to-add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                product_id: document.getElementById('product_id').value,
                name: document.getElementById('product_name').value,
                price: document.getElementById('product_price').value,
                image: document.getElementById('product_image').value,
                quantity: document.getElementById('quantity').value,
                title: document.getElementById('product_title').value,
                color: color.value,
                size: size.value
            })
        })
            .then(res => res.json())
            .then(data => {
                console.log('SERVER RESPONSE:', data); // 👈 ADD THIS
                if (data.success) {
                    let cartCount = document.querySelector('.cart-no');
                    cartCount.innerText = data.count;
                    alert('Added to cart 🛒');
                }
            });

    });
})