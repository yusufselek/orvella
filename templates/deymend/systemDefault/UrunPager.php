<!-- HEADER -->
<div class="col-12 mt-5 ">
    <div class="row">
        <div class="col-12 col-lg-12">
            <nav aria-label="..." class="d-flex justify-content-center">
                <ul class="pagination gap-1 justify-content-lg-start justify-content-center" id="Pagination">

                </ul>
            </nav>
        </div>

    </div>
</div>
<div class="pagination">

</div>
<script src="js/jquery.twbsPagination.min.js" type="text/javascript"></script>
<script>
    $('#Pagination').twbsPagination({
        
        totalPages:'{%TOPLAM_SAYFA%}',
        startPage: '{%SAYFA_NO%}',
        visiblePages: 5,
        href: '{%SAYFA_MAKRO_LINK%}',
        first: false,
        prev: "<i class=\"fa-solid fa-left-long \"></i>Önceki",
        next: "Sonraki<i class=\"fa-solid fa-right-long \"></i>",
        last:false,
        loop: false,
        onPageClick: null,
        paginationClass: "pagination",
        nextClass: "page-item next",
        prevClass: "page-item prev",
        lastClass: "last",
        firstClass: "first",
        pageClass: "page-item",
        activeClass: "active",
        disabledClass: "disabled"

    });
</script>
<!-- // HEADER -->
