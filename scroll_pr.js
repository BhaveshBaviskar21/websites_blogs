var page_no_pr = 1;
var loading_pr = false;
var finished_pr = false;
showdata_pr();
$('#right_nav').on('scroll', function(){
    if($(this).scrollTop() + $(this).innerHeight() >= $(this)[0].scrollHeight -1) {
        showdata_pr();
    };
});
function showdata_pr(){
    // Only one request at a time, and stop once there are no more posts
    if (loading_pr || finished_pr) return;
    loading_pr = true;
    $.post("pr_tribs.php",{page_pr:page_no_pr},(response)=>{
        if ($.trim(response) === "") {
            finished_pr = true;
        } else {
            $("#right_nav").append(response);
            page_no_pr++;
        }
    }).always(()=>{ loading_pr = false; });
};
