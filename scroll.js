var page_no = 1;
var loading_pb = false;
var finished_pb = false;
showdata();
$('#main').on('scroll', function(){
    if($(this).scrollTop() + $(this).innerHeight() >= $(this)[0].scrollHeight -1) {
        showdata();
    };
});
function showdata(){
    // Only one request at a time, and stop once there are no more posts
    if (loading_pb || finished_pb) return;
    loading_pb = true;
    $.post("pb_tribs.php",{page:page_no},(response)=>{
        if ($.trim(response) === "") {
            finished_pb = true;
        } else {
            $("#main").append(response);
            page_no++;
        }
    }).always(()=>{ loading_pb = false; });
};
