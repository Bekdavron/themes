jQuery(function($){
    // alert('Hello from Twenty Twenty-One Child theme!');
    $("#search_form").submit(function(event){
        event.preventDefault();
        var searchValue = $("#search_input").val();
        console.log("You searched for: " + searchValue);
    });
});