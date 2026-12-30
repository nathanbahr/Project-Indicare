
<!DOCTYPE html>
<html lang="en">
<head>
	<?php include_once("head.php") ?>
	<title>TOCRG</title>
</head>

<body>
<?php include_once("dbconnect.php") ?>


			<?php 
				$today = date("Y-m-d");
				$weekstart = date("Y-m-d", strtotime("last week sunday"));
				$weekend = date("Y-m-d", strtotime("this week saturday"));
				$year = date("Y");
				$lastyear = date("Y")-1;
				$thisday = date("m-d");
				$month = date("F");
				$pastyears = date("Y")-50;	
			?>



<div class="timeline">
	<div class="content">

	<?php include_once("banner.php") ?>

		<!--On this day-->
		<?php
			$query = $handler->query
			(
				"SELECT * 
				FROM `ALL` 
				WHERE `Timeline` LIKE '%-{$thisday}'
				AND `History` LIKE '%{$month}%'
				ORDER BY `Item` ASC"
			);
			
			if($query->rowCount() > 0) {
				echo ("<h2>on this day</h2>");
			} 
			else{
				echo ("<h2>on this day:</h2> nothing happened");
			};
			include ("result.php");
		?>

            <p><a href="https://www.computerhistory.org/tdih/">Today in computer history</a></p>

	</div>

    <div class="container left">
        <div class="content">
            <h2>1837</h2>
            <p>Charles Babbage designs the Analytical Engine, a steam-powered computer</p>
        </div>
    </div>
    <div class="container right">
        <div class="content">
            <h2>1936</h2>
            <p>Konrad Zuse builds Z1, the first programmable binary computer</p>
        </div>
    </div>
    <div class="container left">
        <div class="content">
            <h2>1946</h2>
            <p>ENIAC, the first electronic general-purpose computer, is completed</p>
        </div>
	</div>
	<div class="container right">
        <div class="content">
            <h2>1954</h2>
            <p>John Backus develops FORTRAN, the first high-level programming language</p>
        </div>
    </div>
    <div class="container left">
        <div class="content">
            <h2>1964</h2>
            <p>IBM introduces OS/360, the first mass-produced operating system</p>
        </div>
    </div>
	<div class="container right">
        <div class="content">
            <h2>1973</h2>
            <p>Ethernet developed at Xerox PARC</p>
        </div>
    </div>
	<div class="container left">
		<div class="content">
			<h2>1989</h2>
			<p>Tim Berners-Lee invents the World Wide Web</p>
		</div>
	</div>
	<div class="container right">
        <div class="content">
            <h2>1998</h2>
            <p>Google performs its first internet search</p>
        </div>
    </div>
	<div class="container left">
        <div class="content">
            <h2>2007</h2>
            <p>Steve Jobs announces the Apple iPhone</p>
        </div>
    </div>
	<div class="container right">
        <div class="content">
            <h2>2010</h2>
            <p>IBM’s Watson defeats Jeopardy! contestants</p>
        </div>
    </div>

</div>

	<?php include_once("footer.php") ?>
	</body>
</html>