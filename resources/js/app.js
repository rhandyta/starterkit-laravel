import $ from 'jquery';

window.$ = window.jQuery = $;

$(function() {
    const token = $(`meta[name="csrf-token"]`).attr("content");
    if(token) {
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": token
            }
        })
    }
})
