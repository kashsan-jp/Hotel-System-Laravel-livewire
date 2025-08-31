

<div style="
    text-align:center; 
    background-color:rgb(249, 208, 215);
    padding: 20px;
    color:gray;
    ">
    <H1 style="font-size: 1.5rem">Your Data</H1>
    <div style="font-size: 1.2rem">Username: {{Auth::user()->name}}</div>
    <div style="font-size: 1.2rem">ID: {{Auth::user()->id}}</div>
    <div style="margin-top: 30px;">
        <button 
            type="button" 
            onClick="history.back()" 
            style="
                width:150px;  
                background-color:green; 
                margin:auto;
                color:white;
                padding: 5px;
                border-radius: 10px;
                ";
                >
            戻る<br> Back to Home
        </button>
    </div>
</div>


