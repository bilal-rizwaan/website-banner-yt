<footer>
    <div class="container d-flex justify-content-between align-items-center">
        <h3>Ready to work with us?</h3>
        <ul class="d-flex">
            <li><a href="mailto:<?php echo $locEmail ?>"><?php echo $locEmail ?></a></li>
            <li><a href="tel:<?php echo $locNumber ?>"><?php echo $locNumber ?></a></li>
        </ul>
    </div>
</footer>

<div id="myModal" class="modal fade contact_popup" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="popup_form">
                <button type="button" class="close_popup" data-bs-dismiss="modal" aria-label="Close"><i
                        class="fas fa-times"></i></button>
                <h3 class="title">Get In Touch</h3>
                <form action="" method="GET" autocomplete="off" class="leadform lfcta">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form_field">
                                <input type="text" name="name" class="c_field" placeholder="Your Name">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form_field">
                                <input type="email" class="c_field" name="email" placeholder="Your Email Address">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form_field">
                                <input type="text" name="phone" class="c_field" placeholder="Your Phone Number">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form_field">
                                <textarea class="c_field" name="message" rows="5" placeholder="Your Message"></textarea>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault1">
                                <label class="form-check-label" for="flexCheckDefault1">To receive our weekly
                                    Newsletter/SMS and offers check here. You can unsubscribe at any time.</label>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <button type="submit" class="c_btn btn_green lfbtn">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="assets/js/jquery-3.6.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@26.0.6/build/js/intlTelInput.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://code.jquery.com/ui/1.13.0-rc.3/jquery-ui.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
<script src="https://unpkg.com/lenis@1.3.6/dist/lenis.min.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>
<script src="assets/js/custom.js"></script>
<script>
    const input = document.querySelector(".phone");
    window.intlTelInput(input, {
        initialCountry: "us",
        loadUtils: () => import("https://cdn.jsdelivr.net/npm/intl-tel-input@26.0.6/build/js/utils.js"),
    });
     $(".open_model").click(function () {
        $(".contact_popup").modal("show")
    })
</script>
</body>

</html>