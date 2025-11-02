$(document).ready(() => {
    $(document).on('change', '#filter-sort', function(e) {
        e.preventDefault();

        let qvalue = $('#filter').serialize().split('=')[1];
        let params = new URLSearchParams(window.location.search);
        if(params.has('sort_by')){
            params.set('sort_by',qvalue);
            url = window.location.pathname +'?'+params.toString();
        } else {
            url = window.location.pathname+'?sort_by='+qvalue;
        }
        updatecontent(url)
        history.pushState({},'',url)
    });
    window.addEventListener('popstate',function () {
        if(history.state == null) {
            url = window.location.pathname;
            history.replaceState('','',url);
            updatecontent(url);
        } else {
            url = window.location.pathname + window.location.search;
            updatecontent(url);
        }
    })
    function updatecontent(url) {
        console.log(url);
        $.get(url, function(response) {
            parser = new DOMParser();
            doc = parser.parseFromString(response, 'text/html');
            content = doc.querySelector('.row')
            $('.row').empty();
            $('.row').html(content);
        }).fail(function (){
            console.log('error');
        })
    }
});