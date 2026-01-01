$("a.delete").on("click", function (e) {
    e.preventDefault();

    if (confirm("Are you sure?")) {
        const form = $("<form>");
        form.attr('method', 'post');
        form.attr('action', $(this).attr('href'));
        form.appendTo('body');
        form.submit();
    }
});

$.validator.addMethod("dateTime", function (value, _element) {
    return (value === "") || !isNaN(Date.parse(value));
}, "Please enter a valid date and time.");

$("#formArticle").validate({
    rules: {
        title: "required",
        content: "required",
        published_at: "dateTime"
    },
    submitHandler: function (form) {
        form.submit();
    }
});

$("button.publish").on("click", function () {

    const id = $(this).data("id");
    const button = $(this);

    $.ajax({
        url: "/admin/publish-article.php",
        type: "POST",
        data: {id: id}
    })
        .done(function (data) {
            button.parent().html(data);
        })
        .fail(function (data) {
            alert("An error occured");
        });

});

$('#published_at').datetimepicker({
    format: 'Y-m-d H:i:s'
});

$("#formContact").validate({
    rules: {
        email: {
            required: true,
            email: true
        },
        subject: "required",
        message: "required"
    },
    submitHandler: function (form) {
        form.submit();
    }
});
