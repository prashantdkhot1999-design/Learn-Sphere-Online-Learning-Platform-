<html>
<head>
	<title>Hlep</title>
	<style>
		.help-main
		{
			position:absolute;
			left:300px;
			width:60%;
			height:81%;
			background-color:darkkhaki;
		}
		.help-main .close{
			
			margin-right:5px;
			margin-top:-88px;
			float:right;
			font-size:20px;
			padding:3px;
			color:white;
			background-color:red;
			cursor:pointer;
		}
		.help-main .help-controls{
			display:flex;
			position:absolute;
			width:92%;
			height:80%;
			border:2px solid;
			left:30px;
			padding:7px;
		}
		.help-main .help-controls .components span{
			font-size:20px;
			color:lavender;
		}
		.help-main .help-controls .components p{
			font-size:18px;
			margin-left:28px;
			
		}
	</style>
</head>
<body>
	<div class="help-main">
		<h2 style="border-bottom:2px solid lightgray;  text-align:center; color:brown; width:120px; margin-left:400px; font-size:32px;">HELP</h2>
		<span class="close" onclick="RemoveHelp()">X</span>
		<div class="help-controls">
			<div class="components">
				<span style="font-size:26px; color:tomato;">Home ></span><p style="margin-left:0px;">In home page there are 4 components, which shows several no.of resources. Whenever user need it he/she can able to access it easily. such as,</p>
				&nbsp; &nbsp; &nbsp;&nbsp;&nbsp;<span class="comp">Syllabus ></span><p>In syllabus there are no.of syllabus copies, students can able to get the specific copy then he/she can search particular copy by course, year & university.</p>
				&nbsp; &nbsp; &nbsp;&nbsp;&nbsp;<span class="comp">Question Papers ></span><p>In QP there are set of previous year and also model Question Papers, students can able to get the specific copy then he/she can search particular QP by course, sem, year & university.</p>
				&nbsp; &nbsp; &nbsp;&nbsp;&nbsp;<span class="comp">Videos ></span><p>In Videos there are list of courses were shown in that user can select the particular course and get the corresponding tutorial videos and also students can see the ASSISTANCE button in there students can see the Assistance videos like, "How to make online fee payment in UUCMS Website", "How students can challenge for re-valuation"</p>
				&nbsp; &nbsp; &nbsp;&nbsp;&nbsp;<span class="comp">Notes ></span><p>In notes there are no.of PDF notes available. Students can able to get the specific subject notes copy then he/she can search particular notes copy by subject, course, year & university.</p>
			</div>
		</div>
	</div>
</body>
</html>