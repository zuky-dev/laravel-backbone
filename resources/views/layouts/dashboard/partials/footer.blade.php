@persist('footer')
    <footer class="footer">
        <div class="container-fluid">
            <div class="row text-muted">
                <div class="col-12 text-end">
                    <p class="mb-0">
                        {{ now()->format('Y')}} &copy; <a href="https://github.com/zuky-dev" target="_blank">zuky-dev</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>
@endpersist
