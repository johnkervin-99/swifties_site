<?php
$page = basename($_SERVER['PHP_SELF']);
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Oswald&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<style>
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body{
        font-family: "Playfair Display", serif;
        font-weight: 300;
        font-style: normal;
        min-height: 100vh;
        background-image: url(images/about-ts-2.jpg);
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        background-repeat: no-repeat;
    }
    .error{
        font-weight: 600;
        color: var(--text)
    }
    :root{
        --text: #fff ;
        --thepink: #e9427b;
        --shadow: 0 4px 24px 0 rgba(240,147,60,.08);
        --boxshadow: 0 10px 30px rgba(0,0,0,.1);
        --whitish: #fafbfc ;

    }
    @keyframes entrance{
        0%{
            opacity: 0;
            transform: translateY(50px) scale(.8);
            filter: blur(10px);
        }
        100%{
            opacity: 1;
            transform: translateY(0) scale(1);
            filter: blur(1);
        }
    }
    @keyframes slide {
        from{
            opacity: 0;
            transform: translateY(20px);
        }
        to{
            opacity: 1;
            transform: translateY(0);
        }
    }
    @keyframes sparkle {
        0%{ transform: translateY(0px);}
        100%{ transform: translateY(-100px);}
    }
</style>
<?php if($page === 'search_form.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/tylr1.jpg);
    }
    .search{
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 6rem 0 2rem 0;
    }
    .search-container{
        background: rgba(255,255,255,.2);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 20px 40px rgba(0,0,0,.1);
        max-width: 600px;
        width: 100%;
        text-align: center;
        border: 1px solid rgba(255,255,255,.2);
        animation: slide .6s ease;
    }
    .search-header h1, p{
        color: #fafbfc;
    }
    .btn-search{
        margin-top: 10px;
        font-size: 1.2rem;
        letter-spacing: .5px;
        background-color: transparent;
        border: none;
        text-decoration: none;
        color: rgba(250, 160, 190, 0.9);
        transition: all .3s ease;
        padding: 10px;
        padding-bottom: 0px; 
    }
    .btn-search:hover{
        background-color: var(--thepink-light);
        transform: translateY(-2px);
        color: rgba(255,105,180,1);
    }
    .btn-search:focus-visible{
        outline: 2px solid var(--thepink);
        outline-offset: 2px;
        background-color: var(--thepink-light);
    }
    input[type="text"]{
        width: 100%;
        padding: 18px 50px 18px 20px;
        border: 2px solid rgba(255,255,255,.1);
        border-radius: 16px;
        font-size: .95rem;
        transition: all .4s cubic-bezier(.4,0,.2,1);
        background: rgba(255,255,255,.05);
        backdrop-filter: blur(10px);
        color: rgba(255,255,255,.9);
        box-shadow: 
            inset 0 1px 3px rgba(0,0,0,.1),
            0 1px 0 rgba(255,255,255,.1);
    }
    input[type="text"]::placeholder{
        color: rgba(255,255,255,.5);
        transition: color .3s ease;
    }
    input[type="text"]:focus{
        outline: none;
        border-color: rgba(251,166,16,.9);
        background: rgba(255,255,255,.12);
        box-shadow: 0 0 0 3px rgba(251,166,16,0.2);
        transform: translateY(-1px);
    }
    input[type="text"]:focus::placeholder{
        color: rgba(255,255,255,.2);
    }
    .search-results{
        background-color: transparent;
        padding: 3rem 0;
    }
    .search-result-container{
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
    }
    .result-card{
        background-color: rgba(250, 235, 215, .4);
        border-radius: 16px;
        box-shadow: 0 4px 6px rgba(0,0,0,.04);
        border: 1px solid #e9ecef;
        transition: transform .3s ease, box-shadow .3s ease;
        margin-bottom: 1.5rem;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .result-card:hover{
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,.07);
    }
    .result-body{
        padding: 1.5rem;
        display: 1.5rem;
        flex-direction: column;
        flex-grow: 1;
    }
    .result-icon{
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 50%;
        margin-bottom: 1rem;
        border: 2px solid #f1f3f5;
    }
    .result-card-name{
        font-size: 1.2rem;
        font-weight: 600;
        color: darkslategrey;
        margin-bottom: .5rem;
    }
    .result-body h2{
        font-size: 1.2rem;
        color: var(--whitish);
    }
    .result-body p{
        color: lightgrey;
        font-size: .95rem;
        line-height: 1.5;
        margin-bottom: 1rem;
        flex-grow: 1;
    }
    .update-btn, .delete-btn{
        text-decoration: none;
        color: rgba(250, 160, 190, 0.9);
        transition: all .3s ease;
        padding: 2px;
    }
    .update-btn:hover,
    .delete-btn:hover{
        transform: translateY(-2px);
        color: rgba(255,105,180,1);
    }



    
</style>
<?php endif; ?>
<?php if($page === 'guest_index.php'): ?>
<style>
    .header{
        color: var(--text);
        min-height: 100vh;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%);
    }
    .header-content{
        text-align: center;
        z-index: 10;
        position: relative;
        max-width: 800px;
        padding: 2rem;
    }
    .header-title{
        font-size: clamp(4rem, 8vw, 4.5rem);
        font-weight: 100;
        margin-bottom: 1.5rem;
        position: relative;
        animation: entrance .9s ease-out;
    }
    .header-title .up{
        display: inline-block;
        position: relative;
        text-shadow: 0 10px 8px rgba(0,0,0,.3);
    }
    .header-title .header-subtitle .up::before{
        content: '';
        position: absolute;
        top: -10px;
        left: -10px;
        right: -10px;
        bottom: -10px;
        z-index: -1;
    }
    .header-subtitle{
        animation: entrance 1s ease-out;
    }
</style>
<?php endif; ?>
<?php if($page === 'admins.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/tylr1.jpg);
    }
    .admins{
        padding: 4rem 0 2rem 0;
    }
    .admin-header{
        margin-bottom: 2.5rem;
    }
    .admin-header h2{
        font-size: 5rem;
        font-weight: 700;
        color: var(--thepink);
        margin-bottom: .5rem;
        letter-spacing: 1px;
        animation: entrance .7s ease-out;
    }
    .admin-header p{
        font-size: 1.1rem;
        color: var(--text);
        animation: entrance .9s ease-out;
    }
    .admin-body a{
        text-decoration: none;
        color: var(--text);
    }
    .add-btn, .search-btn{
        padding-left: 100px;
        font-size: 1.3rem;
        color: var(--text);
        text-decoration: none;
        transition: all .3s ease;
    }
    .add-btn:hover,
    .search-btn:hover  {
        transform: translateY(-2px);
        color: rgba(255,105,180,1);
    }
    .update-btn, .delete-btn{
        text-decoration: none;
        color: var(--text);
        transition: all .3s ease;
        padding: 2px;
    }
    .update-btn:hover,
    .delete-btn:hover{
        transform: translateY(-2px);
        color: rgba(255,105,180,1);
    }
    .row{
        margin-top: 20px;
    }
    .admin-card{
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        background-color: rgba(153,131,103,.3);
        backdrop-filter: blur(10px);
        transition: all .6s cubic-bezier(.23,1,.32,1);
        margin-bottom: 2rem;
        cursor: pointer;
        animation: entrance .5s ease-in-out;
    }
    .admin-card::before{
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,.1), transparent);
        transition: left .8s;
        z-index: 1;
    }
    .admin-card:hover::before{
        left: 100%;
        opacity: .5;
    }
    .admin-card:hover{
        transform: translateY(-15px), scale(1);
        box-shadow: 0 25px 50px rgba(0,0,0,.4), 0 0 0 1px rgba(255,255,255,.2), inset 0 1px 0 rgba(255,255,255,.1);
    }
    .admin-card .admin-body{
        padding: 2rem 1.5rem;
        position: relative;
        z-index: 2;
    }
    .admin-card .admin-icon{
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 15px;
        transition: all .6s cubic-bezier(.23,1,.32,1);
        box-shadow: 0 10px 30px rgba(0,0,0,.3);
        position: relative;
    }
    .admin-card .admin-card-name{
        margin-top: 1.5rem;
        margin-bottom: 0;
    }
    .admin-card-name{
        list-style: none;
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text);
        transition: all .4s ease;
        text-shadow: 0 2px 10px rgba(0,0,0,.5);
        position: relative;
    }
    .admin-email , .admin-origin{
        font-size: 1rem;
        color: var(--text);
    }
    .admin-card:hover .admin-card-name{
        color: #ff75b1;
    }
    .admins-container .row{
        padding-left: 100px;
        padding-right: 100px;
    }
</style>
<?php endif; ?>
<?php if($page === 'add_admins.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/about-ts-2.jpg);
        line-height: 1.6;
    }
    .form-admin{
       padding: 40px;
       margin: 100px auto;
       background: rgba(255,255,255,.2);
       backdrop-filter: blur(10px) ;
       max-width: 500px;
       border-radius: 16px;    
       box-shadow: var(--boxshadow);
       border: 1px solid rgba(255,255,255,.2);
       animation: slide .6s ease-out;
    }
    .admin-header{
        font-size: 1.8rem;
        font-weight: 300;
        text-align: center;
        margin-bottom: 32px;
        color: var(--whitish);
        letter-spacing: -.5px;
    }
    form{
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .back-btn{
        display: inline-block;
        padding: 10px;
        border-radius: 5px;
        transition: all .3s ease;
        background-color: transparent;
    }
    .back-btn:hover{
        background-color: rgba(255,235,244,.1);
        transform: scale(1.1);
        box-shadow: var(--boxshadow);
    }
    label{
        font-weight: 500;
        color: var(--whitish);
        font-size: .9rem;
        margin-bottom: 6px;
        display: block;
    }
    input[type="text"],
    input[type="password"],
    input[type="email"],
    input[type="datetime-local"]{
        width: 100%;
        padding: 18px 20px;
        border: 2px solid rgba(255,255,255,.1);
        border-radius: 16px;
        font-size: .95rem;
        transition: all .4s cubic-bezier(.4,0,.2,1);
        background: rgba(255,255,255,.05);
        backdrop-filter: blur(10px);
        color: rgba(255,255,255,.9);
        box-shadow: 
            inset 0 1px 3px rgba(0,0,0,.1),
            0 1px 0 rgba(255,255,255,.1);
    }
    input[type="password"]{
        margin-bottom: -1.2rem;
    }
    .checkbox-wrap{
        display: flex;
        align-items: center;
        gap: .5rem;
    }
    input[type="text"]::placeholder,
    input[type="password"]::placeholder,
    input[type="checkbox"]::placeholder,
    input[type="email"]::placeholder,
    input[type="datetime-local"]::placeholder{
        color: rgba(255,255,255,.5);
    }
    input[type="text"]:focus,
    input[type="password"]:focus,
    input[type="checkbox"]:focus,
    input[type="email"]:focus,
    input[type="datetime-local"]:focus{
        outline: none;
        border-color: rgba(251,166,16,.9);
        background: rgba(255,255,255,.12);
        box-shadow: inset 0 1px 3px rgba(0,0,0,.1);
        transform: translateY(-1px);
    }   
    .buttons{
        display: flex;
        gap: 16px;
        margin-top: 24px;
    }
    .add-btn, .clear-btn{
        flex: 1;
        padding: 16px 28px;
        border: none;
        border-radius: 16px;
        font-size: .95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .3s cubic-bezier(.4,0,.2,1);
        text-transform: uppercase;
        letter-spacing: .5px;
        position: relative;
        overflow: hidden;
    }
    .add-btn{
        background: linear-gradient(135deg, #e9427b 0%, #ff75b1 100%);
        color: var(--text);
    }
    .add-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
    }
    .add-btn:active{
        transform: translateY(-1px);
    }
    .clear-btn{
        background: rgba(255,255,255,.05);
        color: rgba(255,255,255,.8);
        border: 2px solid rgba(255,255,255,.15);
        backdrop-filter: blur(10px);
    }
    .clear-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
        background: rgba(255,255,255,.1);
    }
    .clear-btn:active{
        transform: translateY(-1px);
    }
</style>
<?php endif; ?>
<?php if($page === 'edit_admins.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/about-ts-2.jpg);
        line-height: 1.6;
    }
    .form-admin-container{
       padding: 40px;
       margin: 100px auto;
       background: rgba(255,255,255,.2);
       backdrop-filter: blur(10px) ;
       max-width: 500px;
       border-radius: 16px;    
       box-shadow: var(--boxshadow);
       border: 1px solid rgba(255,255,255,.2);
       animation: slide .6s ease-out;
    }
    .admin-header{
        font-size: 1.8rem;
        font-weight: 300;
        text-align: center;
        margin-bottom: 32px;
        color: var(--whitish);
        letter-spacing: -.5px;
    }
    form{
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .back-btn{
        display: inline-block;
        padding: 10px;
        border-radius: 5px;
        transition: all .3s ease;
        background-color: transparent;
    }
    .back-btn:hover{
        background-color: rgba(255,235,244,.1);
        transform: scale(1.1);
        box-shadow: var(--boxshadow);
    }
    label, .current-img-path{
        font-weight: 500;
        color: var(--whitish);
        font-size: .9rem;
        margin-bottom: 6px;
        display: block;
    }
    .current-img{
        width: 100%;
        height: 250px;
        object-fit: cover;
        object-position: top;
        border-radius: 15px;
        transition: all .6s cubic-bezier(.23,1,.32,1);
        box-shadow: var(--boxshadow);
        position: relative;
    }
    input[type="text"],
    input[type="password"],
    input[type="email"],
    input[type="datetime-local"]{
        width: 100%;
        padding: 18px 20px;
        border: 2px solid rgba(255,255,255,.1);
        border-radius: 16px;
        font-size: .95rem;
        transition: all .4s cubic-bezier(.4,0,.2,1);
        background: rgba(255,255,255,.05);
        backdrop-filter: blur(10px);
        color: rgba(255,255,255,.9);
        box-shadow: 
            inset 0 1px 3px rgba(0,0,0,.1),
            0 1px 0 rgba(255,255,255,.1);
    }
    input[type="password"]{
        margin-bottom: -1.2rem;
    }
    .checkbox-wrap{
        display: flex;
        align-items: center;
        gap: .5rem;
    }
    input[type="text"]::placeholder,
    input[type="password"]::placeholder,
    input[type="checkbox"]::placeholder,
    input[type="email"]::placeholder,
    input[type="datetime-local"]::placeholder{
        color: rgba(255,255,255,.5);
    }
    input[type="text"]:focus,
    input[type="password"]:focus,
    input[type="checkbox"]:focus,
    input[type="email"]:focus,
    input[type="datetime-local"]:focus{
        outline: none;
        border-color: rgba(251,166,16,.9);
        background: rgba(255,255,255,.12);
        box-shadow: inset 0 1px 3px rgba(0,0,0,.1);
        transform: translateY(-1px);
    }   
    .buttons{
        display: flex;
        gap: 16px;
        margin-top: 24px;
    }
    .update-btn, .reset-btn{
        flex: 1;
        padding: 16px 28px;
        border: none;
        border-radius: 16px;
        font-size: .95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .3s cubic-bezier(.4,0,.2,1);
        text-transform: uppercase;
        letter-spacing: .5px;
        position: relative;
        overflow: hidden;
    }
    .update-btn{
        background: linear-gradient(135deg, #e9427b 0%, #ff75b1 100%);
        color: var(--text);
    }
    .update-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
    }
    .update-btn:active{
        transform: translateY(-1px);
    }
    .reset-btn{
        background: rgba(255,255,255,.05);
        color: rgba(255,255,255,.8);
        border: 2px solid rgba(255,255,255,.15);
        backdrop-filter: blur(10px);
    }
    .reset-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
        background: rgba(255,255,255,.1);
    }
    .reset-btn:active{
        transform: translateY(-1px);
    }
</style>
<?php endif; ?>
<?php if($page === 'guest_about.php'): ?>
<style>
    .about{
        background: linear-gradient(135deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%);
        padding: 4rem 0 2rem 0;
    }
    .about-header{
        margin-bottom: 2.5rem;
    }
    .about-header h2{
        font-size: 5rem;
        font-weight: 700;
        color: var(--thepink);
        margin-bottom: .5rem;
        letter-spacing: 1px;
        animation: entrance .7s ease-out;
    }
    .about-header p{
        font-size: 1.1rem;
        color: var(--text);
        animation: entrance .9s ease-out;
    }
    .about-card a{
        text-decoration: none;
    }
    .about-card{
        background: linear-gradient(rgba(60,40,3,.6));
        border-radius: 1rem;
        box-shadow: var(--shadow);
        padding: 2.5rem 1.5rem 1.5rem 1.5rem;
        transition: transform .18s cubic-bezier(.4,0,.2,1),box-shadow .18s;
        width: 25rem;
        margin-bottom: 1.5rem;
        margin-right: 1.5rem;
        animation: entrance 1s ease-in-out;
    }
    .about-card:hover, .about-card:focus-within{
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 8px 32px 0 rgba(233,200,66,.15);
    }
    .card-title{
        color: var(--thepink);
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: .5rem;
        animation: entrance 1.2s ease;
    }
    .card-text{
        font-size: 1rem;
        color: var(--text);
        animation: entrance 1.3s ease;
    }
    .stats-section{
        margin-top: 2.5rem;
        background: var(--thepink);
        color: var(--text);
        border-radius: 1rem;
        box-shadow: var(--shadow);
        padding: 2rem 1rem;
        animation: entrance 1.5s ease;  
    }
    .stat-item{
        margin-bottom: 1rem;
    }
    .stat-number{
        display: block;
        font-size: 2rem;
        font-weight: 700;
    }
    .stat-label{
        font-size: 1.5rem;
    }
    .about-container .row{
        padding-left: 100px;
    }
    @media (max-width: 991px) {
        .about-card{
            min-height: 220px;
            padding: 1.5rem 1rem;
            width: 25rem;
        }
    }

</style>
<?php endif; ?>
<?php if($page === 'admin_about.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/about-ts-2.jpg);
    }
    .about{
        padding: 4rem 0 2rem 0;
    }   
    .about-header{
        margin-bottom: 2.5rem;
    }
    .about-header h2{
        font-size: 5rem;
        font-weight: 700;
        color: var(--thepink);
        margin-bottom: .5rem;
        letter-spacing: 1px;
        animation: entrance .7s ease-out;
    }
    .about-header p{
        font-size: 1.1rem;
        color: var(--text);
        animation: entrance .9s ease-out;
    }
    .add-btn, .search-btn{
        text-decoration: none;
        padding-left: 100px;
        font-size: 1.3rem;
        color: var(--text);
        animation: slide 1.2s ease-in-out;
        transition: all .3s ease;
    }
    .add-btn:hover,
    .search-btn:hover{
        transform: translateY(-2px);
        color: rgba(255,105,180,1);
    }
    .update-btn, .delete-btn{
        text-decoration: none;
        color: var(--text);
        transition: all .3s ease;
        padding: 2px;
    }
    .update-btn:hover,
    .delete-btn:hover{
        transform: translateY(-2px);
        color: rgba(255,105,180,1);
    }
    .up-del-btn{
        margin-bottom: 5px;
    }
    .row{
        margin-top: 20px;
    }
    .about-card{
        background: linear-gradient(rgba(60,40,3,.6));
        border-radius: 1rem;
        box-shadow: var(--shadow);
        padding: 2.5rem 1.5rem 1.5rem 1.5rem;
        transition: transform .18s cubic-bezier(.4,0,.2,1),box-shadow .18s;
        width: 24rem;
        margin-bottom: 1.5rem;
        animation: entrance 1s ease-in-out; 
    }
    .about-card:hover, .about-card:focus-within{
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 8px 32px 0 rgba(233,200,66,.15);
    }
    .card-title{
        color: var(--thepink);
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: .5rem;
        animation: entrance 1.3s ease;
    }
    .card-text , .card-footer{
        font-size: 1rem;
        color: var(--text);
        animation: entrance 1.3s ease;
    }
    .stats-section{
        margin-top: 2.5rem;
        background: var(--thepink);
        color: var(--text);
        border-radius: 1rem;
        box-shadow: var(--shadow);
        padding: 2rem 1rem;
        animation: entrance 1.5s ease;
    }
    .stat-item{
        margin-bottom: 1rem;
    }
    .stat-number{
        display: block;
        font-size: 2rem;
        font-weight: 700;
    }
    .stat-label{
        font-size: 1.5rem;
    }
    .about-container .row{
        padding-left: 100px;
        padding-right: 100px;
    }
</style>
<?php endif; ?>
<?php if($page === 'add_about.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/about-ts-2.jpg);
        line-height: 1.6;
    }
    .form-about{
       padding: 40px;
       margin: 100px auto;
       background: rgba(255,255,255,.2);
       backdrop-filter: blur(10px) ;
       max-width: 500px;
       border-radius: 16px;    
       box-shadow: var(--boxshadow);
       border: 1px solid rgba(255,255,255,.2);
       animation: slide .6s ease-out;
    }
    .about-header{
        font-size: 1.8rem;
        font-weight: 300;
        text-align: center;
        margin-bottom: 32px;
        color: var(--whitish);
        letter-spacing: -.5px;
    }
    form{
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .back-btn{
        display: inline-block;
        padding: 10px;
        border-radius: 5px;
        transition: all .3s ease;
        background-color: transparent;
    }
    .back-btn:hover{
        background-color: rgba(255,235,244,.1);
        transform: scale(1.1);
        box-shadow: var(--boxshadow);
    }
    label{
        font-weight: 500;
        color: var(--whitish);
        font-size: .9rem;
        margin-bottom: 6px;
        display: block;
    }
    input[type="text"],
    input[type="datetime-local"],
    textarea{
        width: 100%;
        padding: 18px 20px;
        border: 2px solid rgba(255,255,255,.1);
        border-radius: 16px;
        font-size: .95rem;
        transition: all .4s cubic-bezier(.4,0,.2,1);
        background: rgba(255,255,255,.05);
        backdrop-filter: blur(10px);
        color: rgba(255,255,255,.9);
        box-shadow: 
            inset 0 1px 3px rgba(0,0,0,.1),
            0 1px 0 rgba(255,255,255,.1);
    }
    input[type="text"]::placeholder,
    textarea::placeholder{
        color: rgba(255,255,255,.5);
    }
    input[type="text"]:focus,
    input[type="datetime-local"]:focus,
    textarea:focus{
        outline: none;
        border-color: rgba(251,166,16,.9);
        background: rgba(255,255,255,.12);
        box-shadow: inset 0 1px 3px rgba(0,0,0,.1);
        transform: translateY(-1px);
    }   
    .buttons{
        display: flex;
        gap: 16px;
        margin-top: 24px;
    }
    .add-btn, .clear-btn{
        flex: 1;
        padding: 16px 28px;
        border: none;
        border-radius: 16px;
        font-size: .95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .3s cubic-bezier(.4,0,.2,1);
        text-transform: uppercase;
        letter-spacing: .5px;
        position: relative;
        overflow: hidden;
    }
    .add-btn{
        background: linear-gradient(135deg, #e9427b 0%, #ff75b1 100%);
        color: var(--text);
    }
    .add-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
    }
    .add-btn:active{
        transform: translateY(-1px);
    }
    .clear-btn{
        background: rgba(255,255,255,.05);
        color: rgba(255,255,255,.8);
        border: 2px solid rgba(255,255,255,.15);
        backdrop-filter: blur(10px);
    }
    .clear-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
        background: rgba(255,255,255,.1);
    }
    .clear-btn:active{
        transform: translateY(-1px);
    }


</style>
<?php endif; ?>
<?php if($page === 'edit_about.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/about-ts-2.jpg);
        line-height: 1.6;
    }
    .form-about-container{
        padding: 40px;
        margin: 100px auto;
        background: rgba(255,255,255,.2);
        backdrop-filter: blur(10px);
        max-width: 500px;
        border-radius: 15px;
        box-shadow: var(--boxshadow);
        border: 1px solid rgba(255,255,255,.2);
        animation: slide .6s ease-out;
    }
    .about-header{
        font-size: 1.8rem;
        font-weight: 300;
        text-align: center;
        margin-bottom: 32px;
        color: var(--whitish);
        letter-spacing: -.5px;
    }
    form{
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .back-btn{
        display: inline-block;
        padding: 10px;
        border-radius: 5px;
        transition: all .3s ease;
        background-color: transparent;
    }
    .back-btn:hover{
        background-color: rgba(255,235,244,.1);
        transform: scale(1.1);
        box-shadow: var(--boxshadow);
    }
    label{
        font-weight: 500;
        color: var(--whitish);
        font-size: .9rem;
        margin-bottom: 6px;
        display: block;
    }
    input[type="text"],
    input[type="datetime-local"],
    textarea{
        width: 100%;
        padding: 18px 20px;
        border: 2px solid rgba(255,255,255,.1);
        border-radius: 16px;
        font-size: .95rem;
        transition: all .4s cubic-bezier(.4,.0,.2,1);
        background: rgba(255,255,255,.05);
        backdrop-filter: blur(10px);
        color: rgba(255,255,255,.9);
        box-shadow: 
            inset 0 1px 3px rgba(0,0,0,.1),
            0 1px 0 rgba(255,255,255,.1);
    }
    input[type="text"]::placeholder,
    textarea::placeholder{
        color: rgba(255,255,255,.5);
    }
    input[type="text"]:focus,
    input[type="datetime-local"]:focus,
    textarea:focus{
        outline: none;
        border-color: rgba(251,166,16,.9);
        background: rgba(255,255,255,.12);
        box-shadow: inset 0 1px 3px rgba(0,0,0,.1);
        transform: translateY(-1px);
    }
    .buttons{
        display: flex;
        gap: 16px;
        margin-top: 24px;
    }
    .update-btn, .reset-btn{
        flex: 1;
        padding: 16px 28px;
        border: none;
        border-radius: 16px;
        font-size: .95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .3s cubic-bezier(.4,0,.2,1);
        text-transform: uppercase;
        letter-spacing: .5px;
        position: relative;
        overflow: hidden;
    }
    .update-btn{
        background: linear-gradient(135deg, #e9427b 0%, #ff75b1) 100%;
        color: var(--text);
    }
    .update-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
    }
    .update-btn:active{
        transform: translateY(-1px);
    }
    .reset-btn{
        background: rgba(255,255,255,.05);
        color: rgba(255,255,255,.8);
        border: 2px solid rgba(255,255,255,.15);
        backdrop-filter: blur(10px);
    }
    .reset-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
        background: rgba(255,255,255,.1);
    }
    .reset-btn:active{
        transform: translateY(-1px);
    }

</style>
<?php endif; ?>
<?php if($page === 'guest_albums.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/about-ts-2.jpg);
    }
    .albums{ 
        padding: 4rem 0 2rem 0;
    }
    .album-header{
        margin-bottom: 2.5rem;
    }
    .album-card{
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        background-color: rgba(153,131,103,.3);
        backdrop-filter: blur(10px);
        transition: all .6s cubic-bezier(.23,1,.32,1);
        margin-bottom: 2rem;
        cursor: pointer;
        animation: entrance .5s ease-in-out;
    }
    .album-card::before{
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,.1), transparent);
        transition: left .8s;
        z-index: 1;
    }
    .album-card:hover::before{
        left: 100%;
        opacity: .5;
    }
    .album-card:hover{
        transform: translateY(-15px), scale(1);
        box-shadow: 0 25px 50px rgba(0,0,0,.4), 0 0 0 1px rgba(255,255,255,.2),inset 0 1px 0 rgba(255,255,255,.1);
    }
    .album-card a{
        text-decoration: none;
    }
    .album-header h2{
        font-size: 5rem;
        font-weight: 700;
        color: var(--thepink);
        margin-bottom: .5rem;
        letter-spacing: 1px;
        animation: entrance .7s ease-out;
    }
    .album-header p{
        font-size: 1.1rem;
        color: var(--text);
        animation: entrance .9s ease-out;
    }
    .album-card .album-body{
        padding: 2rem 1.5rem;
        position: relative;
        z-index: 2;
    }
    .album-card .album-icon{
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 15px;
        transition: all .6s cubic-bezier(.23,1,.32,1);
        box-shadow: 0 10px 30px rgba(0,0,0,.3);
        position: relative;
    }
    .album-card .album-card-title{
        margin-top: 1.5rem;
        margin-bottom: 0;
    }
    .album-card-title{
        list-style: none;
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text);
        transition: all .4s ease;
        text-shadow: 0 2px 10px rgba(0,0,0,.5);
        position: relative;
    }
    .album-card:hover .album-card-title{
        color: var(--thepink);
        text-shadow: 0 0 10px rgba(251,196,36,.5), 0 2 15px rgba(0,0,0,.7);
    }
    .albums-container .row{
        padding-left: 100px;
        padding-right: 100px;
    }
</style>
<?php endif; ?>
<?php if($page === 'admin_albums.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/about-ts-2.jpg);
    }
    .albums{
        padding: 4rem 0 2rem 0;
    }
    .album-header{
        margin-bottom: 2.5rem;
    }
    .album-header h2{
        font-size: 5rem;
        font-weight: 700;
        color: var(--thepink);
        margin-bottom: .5rem;
        letter-spacing: 1px;
        animation: entrance .7s ease-out;
    }
    .album-header p{
        font-size: 1.1rem;
        color: var(--text);
        animation: entrance .9s ease-out;
    }
    .album-body a{
        text-decoration: none;
        color: var(--text);
    }
    .add-btn, .search-btn{
        padding-left: 100px;
        font-size: 1.3rem;
        color: var(--text);
        text-decoration: none;
        transition: all .3s ease;
    }
    .add-btn:hover,
    .search-btn:hover{
        transform: translateY(-2px);
        color: rgba(255,105,180,1);
    }
    .update-btn, .delete-btn{
        text-decoration: none;
        color: var(--text);
        transition: all .3s ease;
        padding: 2px;
    }
    .update-btn:hover,
    .delete-btn:hover{
        transform: translateY(-2px);
        color: rgba(255,105,180,1);
    }
    .row{
        margin-top: 20px;
    }
    .album-card{
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        background-color: rgba(153,131,103,.3);
        backdrop-filter: blur(10px);
        transition: all .6s cubic-bezier(.23,1,.32,1);
        margin-bottom: 2rem;
        cursor: pointer;
        animation: entrance .5s ease-in-out;
    }
    .album-card::before{
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,.1), transparent);
        transition: left .8s;
        z-index: 1;
    }
    .album-card:hover::before{
        left: 100%;
        opacity: .5;
    }
    .album-card:hover{
        transform: translateY(-15px), scale(1);
        box-shadow: 0 25px 50px rgba(0,0,0,.4), 0 0 0 1px rgba(255,255,255,.2), inset 0 1px 0 rgba(255,255,255,.1);
    }
    .album-card .album-body{
        padding: 2rem 1.5rem;
        position: relative;
        z-index: 2;
    }
    .album-card .album-icon{
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 15px;
        transition: all .6s cubic-bezier(.23,1,.32,1);
        box-shadow: 0 10px 30px rgba(0,0,0,.3);
        position: relative;
    }
    .album-card .album-card-title{
        margin-top: 1.5rem;
        margin-bottom: 0;
    }
    .album-card-title{
        list-style: none;
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text);
        transition: all .4s ease;
        text-shadow: 0 2px 10px rgba(0,0,0,.5);
        position: relative;
    }
    .album-card:hover .album-card-title{
        color: #ff75b1;
    }
    .albums-container .row{
        padding-left: 100px;
        padding-right: 100px;
    }
</style>
<?php endif; ?>
<?php if($page === 'add_albums.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/about-ts-2.jpg);
        line-height: 1.6;
    }
    .form-album{
        padding: 40px;
        margin: 100px auto;
        background: rgba(255,255,255,.2);
        backdrop-filter: blur(10px);
        max-width: 500px;
        border-radius: 16px;
        box-shadow: var(--boxshadow);
        border: 1px solid rgba((255,255,255,.2));
        animation: slide .6s ease-out;
    }
    .album-header{
        font-size: 1.8rem;
        font-weight: 300;
        color: var(--whitish);
        margin-bottom: 32px;
        text-align: center;
        letter-spacing: -.5px;
    }
    form{
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .back-btn{
        display: inline-block;
        padding: 10px;
        border-radius: 5px;
        transition: all .3s ease;
        background-color: transparent;
    }
    .back-btn:hover{
        background-color: rgba(255,235,244,.1);
        transform: scale(1.1);
        box-shadow: var(--boxshadow);
    }
    label{
        font-weight: 500;
        color: var(--whitish);
        font-size: .9rem;
        margin-bottom: 6px;
        display: block;
    }
    input[type="text"],
    textarea{
        width: 100%;
        padding: 18px 20px;
        border: 2px solid rgba(255,255,255,.1);
        border-radius: 16px;
        font-size: .95rem;
        transition: all .4s cubic-bezier(.4,0,.2,1);
        background: rgba(255,255,255,.05);
        backdrop-filter: blur(10px);
        color: rgba(255,255,255,.9);
        box-shadow: 
            inset 0 1px 3px rgba(0,0,0,.1),
            0 1px 0 rgba(255,255,255,.1);
    }
    input[type="text"]::placeholder,
    textarea::placeholder{
        color: rgba(255,255,255,.5);
    }
    input[type="text"]:focus,
    textarea:focus{
        outline: none;
        border-color: rgba(251,166,16,.9);
        background: rgba(255,255,255,.12);
        box-shadow: inset 0 1px 3px rgba(0,0,0,.1);
        transform: translateY(-1px);
    }
    .buttons{
        display: flex;
        gap: 16px;
        margin-top: 24px;
    }
    .add-btn, .clear-btn{
        flex: 1;
        padding: 16px 28px;
        border: none;
        border-radius: 16px;
        font-size: .95;
        font-weight: 600;
        cursor: pointer;
        transition: all .3s cubic-bezier(.4,0,.2,1);
        text-transform: uppercase;
        letter-spacing: .5px;
        position: relative;
        overflow: hidden;
    }
    .add-btn{
        background: linear-gradient(135deg, #e9427b 0%, #ff75b1 100%);
        color: var(--text);
    }
    .add-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
    }
    .add-btn:active{
        transform: translateY(-1px);
    }
    .clear-btn{
        background: rgba(255,255,255,.05);
        color: rgba(255,255,255,.8);
        border: 2px solid rgba(255,255,255,.15);
        backdrop-filter: blur(10px);
    }
    .clear-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
        background: rgba(255,255,255,.1);
    }
    .clear-btn:active{
        transform: translateY(-1px);
    }
</style>
<?php endif; ?>
<?php if($page === 'edit_albums.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/about-ts-2.jpg);
        line-height: 1.6;
    }
    .form-album-container{
        padding: 40px;
        margin: 100px auto;
        background: rgba(255,255,255,.2);
        backdrop-filter: blur(10px);
        max-width: 500px;
        border-radius: 16px;
        box-shadow: var(--boxshadow);
        border: 1px solid rgba(255,255,255,.2);
        animation: slide .6s ease-out;
    }
    form{
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .back-btn{
        display: inline-block;
        padding: 10px;
        border-radius: 5px;
        transition: all .3s ease;
        background-color: transparent;
    }
    .back-btn:hover{
        background-color: rgba(255,235,244,.1);
        transform: scale(1.1);
        box-shadow: var(--boxshadow);
    }
    label, .current-img-path{
        font-weight: 500;
        color: var(--whitish);
        font-size: .9rem;
        margin-bottom: 6px;
        display: block;
    }
    input[type="text"],
    textarea{
        width: 100%;
        padding: 18px 20px;
        border: 2px solid rgba(255,255,255,.1);
        border-radius: 16px;
        font-size: .95rem;
        transition: all .4s cubic-bezier(.4,0,.2,1);
        background: rgba(255,255,255,.05);
        backdrop-filter: blur(10px);
        color: rgba(255,255,255,.9);
        box-shadow: 
            inset 0 1px 3px rgba(0,0,0,.1),
            0 1px 0 rgba(255,255,255,.1);
    }
    input[type="text"]::placeholder,
    textarea::placeholder{
        color: rgba(255,255,255,.5);
    }
    input[type="text"]:focus,
    textarea:focus{
        outline: none;
        border-color: rgba(251,166,16,.9);
        background: rgba(255,255,255,.12);
        box-shadow: inset 0 1px 3px rgba(0,0,0,.1);
        transform: translateY(-1px);
    }
    .current-img{
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 15px;
        transition: all .6s cubic-bezier(.23,1,.32,1);
        box-shadow: var(--boxshadow);
        position: relative;
    }
    .buttons{
        display: flex;
        gap: 16px;
        margin-top: 24px;
    }
    .update-btn, .reset-btn{
        flex: 1;
        padding: 16px 28px;
        border: none;
        border-radius: 16px;
        font-size: .95;
        font-weight: 600;
        cursor: pointer;
        transition: all .3s cubic-bezier(.4,0,.2,1);
        text-transform: uppercase;
        letter-spacing: .5px;
        position: relative;
        overflow: hidden;
    }
    .update-btn{
        background: linear-gradient(135deg, #e9427b 0%, #ff75b1 100%);
        color: var(--text);
    }
    .update-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
    }
    .update-btn:active{
        transform: translateY(-1px);
    }
    .reset-btn{
        background: rgba(255,255,255,.05);
        color: rgba(255,255,255,.8);
        border: 2px solid rgba(255,255,255,.15);
        backdrop-filter: blur(10px);
    }
    .reset-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
        background: rgba(255,255,255,.1);
    }
    .reset-btn:active{
        transform: translateY(-1px);
    }
    .album-header{
        font-size: 1.8rem;
        font-weight: 300;
        color: var(--whitish);
        text-align: center;
        margin-bottom: 32px;
        letter-spacing: -.5px;
    }
</style>
<?php endif; ?>
<?php if($page === 'guest_tours.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/about-ts-2.jpg);
    }
    .tours{
        padding: 4rem 0 2rem 0;
    }
    .tour-header{
        margin-bottom: 2.5rem;
    }
    .tour-card{
        display: block;
        position: relative;
        overflow: hidden;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,.1);
        transition: transform .1s ease, box-shadow .3s ease;
        margin-bottom: 1.5rem;
        animation: entrance .7s ease-in-out;
    }
    .tour-card:hover{
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,.2);
    }
    .tour-card-img{
        width: 100%;
        height: 700px;
        object-fit: cover;
        display: block;
    }
    .tour-card-overlay{
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to top, rgba(54, 49, 3,.6) 50%, rgba(44, 44, 11,.7) 100%);
        display: flex;
        align-items: flex-end;
        padding: 1.5rem;
        opacity: 0;
        transition: opacity .1s ease, background .1s ease;
        border-radius: 15px;
    }
    .tour-header h3{
        font-size: 5rem;
        font-weight: 700;
        color: var(--thepink);
        margin-bottom: .5rem;
        letter-spacing: 1px;
        animation: entrance .7s ease-out;
    }
    .tour-header p{
        font-size: 1.1rem;
        color: var(--text);
        animation: entrance .9s ease-out;
    }
    .tour-card:hover .tour-card-overlay{
        opacity: 1;
    }
    .tour-card-caption{
        color: var(--text);
        text-align: left;
        transform: translateY(20px);
        transition: transform .1s ease;
        width: 100%;
    }
    .tour-card:hover .tour-card-caption{
        transform: translateY(0);
    }
    .tour-card-title{
        font-size: 2.5rem;
        margin-bottom: .5rem;
        font-weight: 700;   
        line-height: 1.2;
        color: #ff75b1;
        text-shadow: 0 5px 6px rgba(0,0,0,.4);
    }
    .tour-card-caption p{
        font-size: 1.1rem;
        font-weight: 400;
        margin-bottom: 0;
        line-height: 1.4;   
    }
    .tours-container .row{
        padding-left: 100px;
        padding-right: 100px;
    }
</style>
<?php endif; ?>
<?php if($page === 'admin_tours.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/about-ts-2.jpg);
    }
    .tours{
        padding: 4rem 0 2rem 0;
    }
    .tour-header{
        margin-bottom: 2.5rem;
    }
    .tour-header h3{
        font-size: 5rem;
        font-weight: 700;
        color: var(--thepink);
        margin-bottom: .5rem;
        letter-spacing: 1px;
        animation: entrance .7s ease-out;
    }
    .tour-header p{
        font-size: 1.1rem;
        color: var(--text);
        animation: entrance .9s ease-out;
    }
    .add-btn, .search-btn{
        padding-left: 100px;
        font-size: 1.3rem;
        color: var(--text);
        text-decoration: none;
        transition: all .3s ease;
    }
    .add-btn:hover,
    .search-btn:hover{
        transform: translateY(-2px);
        color: rgba(255,105,180,1);
    }
    .update-btn, .delete-btn{
        color: var(--text);
        text-decoration: none;
        transition: all .3s ease;
    }
    .update-btn:hover,
    .delete-btn:hover{
        transform: translateY(-2px);
        color: rgba(255,105,180,1);
    }
    .tour-card{
        display: block;
        position: relative;
        overflow: hidden;
        border-radius: 15px;
        box-shadow: var(--boxshadow);
        transition: transform .1s ease, box-shadow .1s ease;
        margin-bottom: 1.5rem;
        animation: entrance .7s ease-in-out;
    }
    .tour-card:hover{
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,.2);
    }
    .tour-card-img{
        width: 100%;
        height: 700px;
        object-fit: cover;
        display: block;
    }
    .tour-card-overlay{
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to top, rgba(54, 49, 3,.6) 50%, rgba(44, 44, 11,.7) 100%);
        display: flex;
        align-items: flex-end;
        padding: 1.5rem;
        opacity: 0;
        transition: opacity .1s ease, background .1s ease;
        border-radius: 15px;
    }
    .tour-card:hover .tour-card-overlay{
        opacity: 1;
    }
    .tour-card-title{
        font-size: 2.5rem;
        margin-bottom: .5rem;
        font-weight: 700;   
        line-height: 1.2;
        color: #ff75b1;
        text-shadow: 0 5px 6px rgba(0,0,0,.4);
    }
    .tour-card-caption{
        color: var(--text);
        text-align: left;
        transform: translateY(20px);
        transition: transform .1s ease;
        width: 100%;
    }
    .tour-card:hover .tour-card-caption{
        transform: translateY(0);
    }
    .tour-card-caption p {
        font-size: 1.1rem;
        font-weight: 400;
        margin-bottom: 0;
        line-height: 1.4;
    }
    .tours-container .row{
        padding-top: 30px;
        padding-left: 100px;
        padding-right: 100px;
    }

</style>
<?php endif; ?>
<?php if($page === 'add_tours.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/about-ts-2.jpg);
        line-height: 1.6;
    }
    .form-tours{
        padding: 40px;
        margin: 100px auto;
        background: rgba(255,255,255,.2);
        backdrop-filter: blur(10px);
        max-width: 500px;
        border-radius: 16px;
        box-shadow: var(--boxshadow);
        border: 1px solid rgba(255,255,255,.2);
        animation: slide .6s ease-out;
    }
    .tour-header{
        font-size: 1.8rem;
        font-weight: 300;
        color: var(--whitish);
        margin-bottom: 32px;
        letter-spacing: -.5px;
        text-align: center;
    }
    form{
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .back-btn{
        display: inline-block;
        padding: 10px;
        border-radius: 5px;
        transition: all .3s ease;
        background-color: transparent;
    }
    .back-btn:hover{
        background-color: rgba(255,235,244,.1);
        transform: scale(1.1);
        box-shadow: var(--boxshadow);
    }
    label{
        font-weight: 500;
        color: var(--whitish);
        font-size: .9rem;
        margin-bottom: 6px;
        display: block;
    }
    input[type="text"],
    textarea{
        width: 100%;
        padding: 18px 20px;
        border: 2px solid rgba(255,255,255,.1);
        border-radius: 16px;
        font-size: .95rem;
        transition: all .4s cubic-bezier(.4,0,.2,1);
        background: rgba(255,255,255,.05);
        backdrop-filter: blur(10px);
        color: rgba(255,255,255,.9);
        box-shadow: 
            inset 0 1px 3px rgba(0,0,0,.1),
            0 1px 0 rgba(255,255,255,.1);
    }
    input[type="text"]::placeholder,
    textarea::placeholder{
        color: rgba(255,255,255,.5);
    }
    input[type="text"]:focus,
    textarea:focus{
        outline: none;
        border-color: rgba(251,166,16,.9);
        background: rgba(255,255,255,.12);
        box-shadow: inset 0 1px 3px rgba(0,0,0,.1);
        transform: translateY(-1px);
    }
    .buttons{
        display: flex;
        gap: 16px;
        margin-top: 24px;
    }
    .add-btn, .clear-btn{
        flex: 1;
        padding: 16px 28px;
        border: none;
        border-radius: 16px;
        font-size: .95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .3s cubic-bezier(.4,0,.2,1);
        text-transform: uppercase;
        letter-spacing: .5px;
        position: relative;
        overflow: hidden;
    }
    .add-btn{
        background: linear-gradient(135deg, #e9427b 0%, #ff75b1 100%); ;
        color: var(--text);
    }
    .add-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
    }
    .add:active{
        transform: translateY(-1px);
    }
    .clear-btn{
        background: rgba(255,255,255,.05);
        color: rgba(255,255,255,.8);
        border: 2px solid rgba(255,255,255,.15);
        backdrop-filter: blur(10px);
    }
    .clear-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
        background: rgba(255,255,255,.1);
    }
    .clear-btn:active{
        transform: translateY(-1px);
    }
</style>
<?php endif; ?>
<?php if($page === 'edit_tours.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/about-ts-2.jpg);
    }
    .form-tour-container{
        padding: 40px;
        margin: 100px auto;
        background: rgba(255,255,255,.2);
        backdrop-filter: blur(10px);
        max-width: 500px;
        border-radius: 16px;
        box-shadow: var(--boxshadow);
        border: 1px solid rgba(255,255,255,.2);
        animation: slide .6s ease-out;
    }
    form{
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .back-btn{
        display: inline-block;
        padding: 10px;
        border-radius: 5px;
        transition: all .3s ease;
        background-color: transparent;
    }
    .back-btn:hover{
        background-color: rgba(255,235,244,.1);
        transform: scale(1.1);
        box-shadow: var(--boxshadow);
    }
    label, .current-img-path{
        font-weight: 500;
        color: var(--whitish);
        font-size: .9rem;
        margin-bottom: 6px;
        display: block;
    }
    input[type="text"],
    textarea{
        width: 100%;
        padding: 18px 20px;
        border: 2px solid rgba(255,255,255,.1);
        border-radius: 16px;
        font-size: .95rem;
        transition: all .4s cubic-bezier(.4,0,.2,1);
        background: rgba(255,255,255,.05);
        backdrop-filter: blur(10px);
        color: rgba(255,255,255,.9);
        box-shadow: 
            inset 0 1px 3px rgba(0,0,0,.1),
            0 1px 0 rgba(255,255,255,.1);
    }
    input[type="text"]::placeholder,
    textarea::placeholder{
        color: rgba(255,255,255,.5);
    }
    input[type="text"]:focus,
    textarea:focus{
        outline: none;
        border-color: rgba(251,166,16,.9);
        background: rgba(255,255,255,.12);
        box-shadow: inset 0 1px 3px rgba(0,0,0,.1);
        transform: translateY(-1px);
    }
    .current-img{
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 15px;
        transition: all .6s cubic-bezier(.23,1,.32,1);
        box-shadow: var(--boxshadow);
        position: relative;
    }
    .buttons{
        display: flex;
        gap: 16px;
        margin-top: 24px;
    }
    .update-btn, .reset-btn{
        flex: 1;
        padding: 16px 28px;
        border: none;
        border-radius: 16px;
        font-size: .95;
        font-weight: 600;
        cursor: pointer;
        transition: all .3s cubic-bezier(.4,0,.2,1);
        text-transform: uppercase;
        letter-spacing: .5px;
        position: relative;
        overflow: hidden;
    }
    .update-btn{
        background: linear-gradient(135deg, #e9427b 0%, #ff75b1 100%);
        color: var(--text);
    }
    .update-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
    }
    .update-btn:active{
        transform: translateY(-1px);
    }
    .reset-btn{
        background: rgba(255,255,255,.05);
        color: rgba(255,255,255,.8);
        border: 2px solid rgba(255,255,255,.15);
        backdrop-filter: blur(10px);
    }
    .reset-btn:hover{
        transform: translateY(-2px);
        box-shadow: var(--boxshadow);
        background: rgba(255,255,255,.1);
    }
    .reset-btn:active{
        transform: translateY(-1px);
    }
    .tour-header{
        font-size: 1.8rem;
        font-weight: 300;
        color: var(--whitish);
        text-align: center;
        margin-bottom: 32px;
        letter-spacing: -.5px;
    }

</style>
<?php endif; ?>
<?php if($page === 'verify.php'): ?>
<style>
    body{
        background-image: linear-gradient(90deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%), url(images/about-ts-2.jpg);
    }
    body::after{
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: 
            radial-gradient(3px 3px at 20px 30px, rgba(255,255,255,.8), transparent),
            radial-gradient(1px 1px at 40px 70px, rgba(251,191,36,.9), transparent),
            radial-gradient(2px 2px at 90px 40px, rgba(186,85,211,.8), transparent),
            radial-gradient(1px 1px at 130px 80px, rgba(255,255,255,.6), transparent),
            radial-gradient(2px 2px at 160px 30px, rgba(219,39,51,.7), transparent);
        background-repeat: repeat;
        background-size: 200px 100px;
        animation: sparkle 15s linear infinite;
        pointer-events: none;
        opacity: .7;
    }
    h2{
        font-weight: 900;
        font-size: 3.5rem;
        animation: entrance 1.5s ease;
        background: linear-gradient(45deg, rgba(255,25,153,1), rgba(255,105,180,1));
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        color: transparent;
        margin-bottom: 1.5rem;
    }
    .login-container{
        position: absolute;
        width: 450px;
        height: 40%;
        top: 50%;
        left: 35%;
        text-align: center;
        z-index: 10;
        animation: entrance 1.5s ease;
    }
    .login-form{
        color: var(--text);
        font-size: 1.3rem;
        font-weight: 350;
        animation: entrance 1.5s ease;
    }
    .username-area{
        margin-bottom: 1rem;
    }
    .guest-button {
        position: relative;
        display: inline-block;
    }

    .guest-link {
        display: flex;
        align-items: center;
        text-decoration: none;
        color: #fd72ae;
        transition: all 0.3s ease;
    }

    .fa-house-user {
        font-size: 1.5rem;
        position: relative;
    }

    .as-guest{
        position: absolute;
        top: 50%;
        margin-left: 10px;
        opacity: 0;
        transform: translateY(-50%) translateX(-10px);
        transition: all 0.3s ease;
        color: #ff75b1;
        white-space: nowrap;
        font-size: 1rem;
        font-weight: 600;
    }

    .fa-house-user:hover + .as-guest {
        opacity: 1;
        transform: translateY(-50%) translateX(0);
    }
    button{
        padding: 10px 30px;
        font-size: 1rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        transition: all .3s ease;
        background: linear-gradient(45deg, rgba(255,25,153,1), rgba(255,105,180,1));
        color: var(--text);
        box-shadow: 0 10px 30px rgba(255,245,107,.6);
    }
    button:hover{
        transform: translateY(-3px);
        box-shadow: 0 15px 40px;
    }
</style>
<?php endif; ?>
<?php if($page === 'admin_index.php'): ?>
<style>
    .header{
        color: var(--text);
        min-height: 100vh;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(54, 49, 3,0.6) 0%, rgba(31, 22, 3,0.6) 25%, rgba(46, 42, 1,0.7) 50%, rgba(44, 44, 11,0.7) 75%, rgb(30, 40, 7) 100%);
    }
    .header-content{
        text-align: center;
        z-index: 10;
        position: relative;
        max-width: 800px;
        padding: 2rem;
    }
    .header-title{
        font-size: clamp(4rem, 8vw, 4.5rem);
        font-weight: 100;
        margin-bottom: 1.5rem;
        position: relative;
        animation: entrance .9s ease-out;
    }
    .header-title .up{
        display: inline-block;
        position: relative;
        text-shadow: 0 10px 8px rgba(0,0,0,.3);
    }
    .header-title .header-subtitle .up::before{
        content: '';
        position: absolute;
        top: -10px;
        left: -10px;
        right: -10px;
        bottom: -10px;
        z-index: -1;
    }
    .header-subtitle{
        animation: entrance 1s ease-out;
    }
</style>
<?php endif; ?>
