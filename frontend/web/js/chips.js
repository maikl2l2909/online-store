$(".material-icons").on("click", function(){
    $("#" + $(this).attr("name") + " input:radio").prop("checked", false);
    $("#" + $(this).attr("name") + "input:radio").removeAttr("checked");
    $("input:text" + "#" + $(this).attr("name")).val("");
    $("form#filters").submit();
});