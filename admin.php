<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <style>
        body {
            background-color: aliceblue;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }
        header, footer {
            text-align: center;
            padding: 10px;
            background-color: rgba(0, 0, 0, 0.741);
            color: #f9f9f9;
        }
        nav a {
            text-decoration: none;
            padding: 10px 15px;
            color: #130707;
        }
        main {
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-rows: auto auto auto;
            gap: 5px;
            padding: 10px;
            flex: 1;
            overflow: auto;
            
        }
        section {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: left;
            
            
        }
        h1, h2, h3, h4 {
            margin-left: 15px;
        }
        #dropdown1, #dropdown2, #dropdown3, #dropdown4, #dropdown5 {
            position: relative;
        }
        #dropdown1 #content1, #dropdown5 #content5 {
            display: none;
            position: absolute;
        }
        #dropdown1 #content1, #dropdown5:hover #content5 {
            display: block;
            position: relative;
            margin-left: 15px;
            padding:10px 15px;
        }
        #content2, #content4 {
            margin-left: 15px;
            padding:10px 15px;

        }
        button {
            margin-left: 15px;
            padding: 5px 10px;
            font-weight: bold;
            border-radius: 5px;
            border: none;
            background-color: rgba(212, 201, 201, 0.945);
            margin: 5px;
        }
        footer p {
            color:white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        #dropdown1 a {
            text-decoration: none;
            padding: 10px 15px;
            color: black;
            font-weight: bold;

        }
        #dropdown2 a {
            text-decoration: none;
            padding: 10px 15px;
            color: black;
            font-weight: bold;
        }
        #dropdown4 a {
            text-decoration: none;
        }
        #dropdown5 a {
            text-decoration: none;
        }
        #shutdowns a {
            text-decoration: none;
        }
        #voterlist {
            max-height: 200px; /* Adjust the height as needed */
            overflow-y: auto;
            border: 1px solid #ccc;
            padding: 10px;
        }
        .progress-stats {
            display: flex;
            justify-content: space-around;
            padding: 10px;
            margin: 10px 0;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .progress-stats div {
            flex: 1;
            text-align: center;
        }
        #dropdown3 label{
            color: black;
            font-weight: bold;
        }
        #dropdown4 a{
            color: black;
            font-weight: bold;
        }
        #viewvoter a{
            color: black;
            font-weight: bold;
        }
        .progress-stats{
            color: black;
            font-weight: bold;
            font-size: small;
        }
        #nav1 a{
            color: white;
            font-weight: lighter;
            font-size: large;
        }
        #shutdowns a{
            color: black;
        }

        #dropdown5 a{
            color: black;
        }
        button {
            border-radius: 5px;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            background-color: rgba(61, 53, 53, 0.486);
            color: rgb(1, 9, 15);
            margin: 5px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Admin Dashboard</h1>
        <nav id="nav1">
            <a href="admin.php">Home</a>
            <a href="vote.php">Voting</a>
            <a href="read_help.php">Support</a>
            <a href="candidate.php">Candidates</a>
        </nav>
    </header>
    <main>
        <section id="electionmanagement">
            <h2>Election Management</h2>
            <div id="dropdown1">
                <a href="">Select Ballot Type</a>
                <nav id="content1">
                    <form method="post" action="" onsubmit="ballottype(event)">
                    <label><input type="checkbox"> singlechoice</label><br>
                    <label><input type="checkbox"> Multichoice</label><br>
                    <label><input type="checkbox"> Uncontested</label><br>
                    <label><input type="checkbox"> Executive</label>
                    </form>
                </nav>
            </div>
            <div id="dropdown2">
                <a href="">Select the Candidate</a>
                <br>
                <div id="content2">
                    <form method="post" action="" onsubmit="candidateselect(event)">
                    <label><input type="checkbox"> Candidate 1</label><br>
                    <label><input type="checkbox"> Candidate 2</label><br>
                    <label><input type="checkbox"> Candidate 3</label><br>
                    <label><input type="checkbox"> Candidate 4</label>
                    </form>
                </div>
            </div>
            <br>
            <div id="dropdown3">
                <form method="post" action="" onsubmit="selectdate()">
                <label>Select Date</label>
                <input id="date" type="date">
                </form>
                <br>
            </div>
            <div id="dropdown4">
                <form >
                <a href="">Select Duration</a>
                <br>
                <div id="content4">
                    <label><input type="checkbox"> 1 Day</label><br>
                    <label><input type="checkbox"> 2 Days</label><br>
                    <label><input type="checkbox"> 1 Week</label><br>
                    <label><input type="checkbox"> 1 Month</label>
                </div>
                </form>
            </div>
            <br>
            <button id="confirmmanage">Confirm</button>
            <button id="resetbtn">Reset</button>
        </section>
        <section id="votermanagement">
            <h2>Voter Management</h2>
            <nav id="viewvoter">
                <a href="">Voter list</a>
            </nav>
            <br>
            <div id="voterlist">
                <ol>
                    <li>Voter 1</li>
                    <li>Voter 2</li>
                    <li>Voter 3</li>
                    <li>Voter 4</li>
                    <li>Voter 5</li>
                    <li>Voter 6</li>
                    <li>Voter 7</li>
                    <li>Voter 8</li>
                    <li>Voter 9</li>
                    <li>Voter 10</li>
                    <!-- Add more voters as needed -->
                </ol>
            </div>
            <br>
            <button id="addnew">Add New Voter</button>
            <button>Remove Voter</button>
            <br>
            <br>
            <button id="confirmvoter">Confirm</button>
        </section>
        <section id="progress">
            <h2>Progress</h2>
            <div class="progress-stats">
                <div id="ongoingvoting">Ongoing Voting: <span id="ongoing-count"></span></div>
                <div id="finalizedvoting">Finalized Voting: <span id="finalized-count"></span></div>
                <div id="scheduledvoting">Scheduled Voting: <span id="scheduled-count"></span></div>
            </div>
            <h3 id="overview">Overview</h3>
            <div id="graph"></div>
            <button id="download">Download Progress</button>
        </section>
        <section id="systemlog">
            <h4>System Log</h4>
            <div id="shutdowns">
                <a href="">Shutdowns</a>
            </div>
            <div id="dropdown5">
                <a href="">Updates</a>
                <nav id="content5">
                    <a href="">Version 2.4.05</a><br>
                    <a href="">Version 2.4.04</a><br>
                    <a href="">Version 2.4.03</a><br>
                    <a href="">Version 2.4.02</a><br>
                    <a href="">Version 2.4.01</a><br>
                    <a href="">Version 2.4.00</a><br>
                </nav>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; Copyright Reserved</p>
    </footer>
    <script src=""></script>
</body>
</html>
