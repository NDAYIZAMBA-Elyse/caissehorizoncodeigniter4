                <!-- partial:partials/_footer.html -->
                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright ©
                            BeautyGreen 2025</span>
                        <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">By <a
                                href="https://www.beautygreen.com/" target="_blank">BeautyGreen.com</a></span>
                    </div>
                </footer>
                <!-- partial -->

                <script>
                    function toast(title, message, type = 'danger') {
                        $.toast({
                            heading: title,
                            text: message,
                            icon: type,
                            position: 'top-right',
                            stack: false
                        });
                    }
                </script>
