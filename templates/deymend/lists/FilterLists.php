<!-- HEADER -->

<!-- // HEADER -->
<!-- BODY -->
<div class="sidebar-widget filterBox filter-widget">
    <div class="widget-title"><h2>{%LISTE_ICERIK%}</h2></div>

    <div class="widget-content filterby filterDD">
        <ul class="items tags-list ">

            <!-- // BODY -->
            <!-- SUBBODY -->
            <li class="secondary.main">
                {%LISTE_ICERIK%}
        </ul>
    </div>
</div>
<!-- // SUBBODY -->
<!-- FOOTER -->
<script>
    $(".filterBox").each(function(){
        $(this).find("ul").addClass($.trim($(this).find(".widget-title").text().toLowerCase()));
    });
</script>

<!-- // FOOTER -->
