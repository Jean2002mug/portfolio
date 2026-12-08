<?php
return [
    'sightreading' => [
        'title' => 'Sightreading App', 'kind' => 'Desktop application', 'stack' => 'Java / JavaFX / MIDI',
        'summary' => 'A desktop practice tool that turns a MIDI keyboard into a sight-reading exercise.',
        'detail' => 'The JavaFX interface displays a generated measure and scores the notes a musician plays. Separate MIDI and computer-keyboard input services feed the same practice session, so a musician can use the app without a piano. JUnit tests cover chord and measure generation.',
        'links' => ['Source code' => 'https://github.com/Jean2002mug/Sightreading-app', 'Download app (ZIP, 71 MB)' => 'assets/download/Sightreading%20App-1.0.zip'],
    ],
    'gravity' => [
        'title' => 'Gravity Calculator', 'kind' => 'Scientific computing', 'stack' => 'Python / FastAPI / TypeScript',
        'summary' => 'A web calculator for exploring gravitational force, acceleration, and escape velocity.',
        'detail' => 'The TypeScript API forwards calculation requests to a Python service built with FastAPI. The API retries transient failures while the hosted service wakes up and passes input validation errors back to the caller. This keeps the physics formulas in one service.',
        'links' => ['Open calculator' => 'https://gravitykalkilateri2023.com/', 'Source code' => 'https://github.com/Jean2002mug/Gravity-Calculator'],
    ],
    'csv-parser' => [
        'title' => 'CSV Parser in C', 'kind' => 'Systems programming', 'stack' => 'C / File I/O',
        'summary' => 'A reader and writer for comma-delimited records with explicit memory management.',
        'detail' => 'The parser reads one character at a time and grows its field buffer as needed. Each record stores the fields and their lengths, and the caller releases allocated records with the supplied free functions. The parser handles simple comma-delimited files. Quoted commas fall outside its format.',
        'links' => ['Source code' => 'https://github.com/Jean2002mug/csv-parser-c'],
    ],
    'attendify' => [
        'title' => 'Attendify Forum', 'kind' => 'Web application', 'stack' => 'PHP / CodeIgniter / MySQL',
        'summary' => 'A support forum for childcare administrators and providers who use Attendify.',
        'detail' => 'The forum organizes announcements, billing questions, and technical support into separate categories. Visitors can read discussions, while posting and commenting require an account. My work at Attendify also involved investigating SQL queries and tracing issues across application and API workflows.',
        'links' => ['Open forum' => 'https://forum.useattendify.com/', 'My role at Attendify' => 'about.php#work'],
    ],
    'publishing' => [
        'title' => 'Authors and Book Publisher Data', 'kind' => 'Data analysis', 'stack' => 'Python / Pandas / Matplotlib',
        'summary' => 'An analysis of genre, reader ratings, and sales in the CORGIS publishing dataset.',
        'detail' => 'The analysis groups books by genre to compare daily sales, ratings, and review counts. It also encodes publisher type for correlation analysis. The charts describe associations within this dataset, leaving the question of what causes a book to sell open.',
        'links' => ['Source code' => 'https://github.com/Jean2002mug/Data-science-final-project'],
    ],
    'pytest' => [
        'title' => 'pytest-qt documentation', 'kind' => 'Open source', 'stack' => 'Python / pytest / Qt',
        'summary' => 'A proposed documentation change for tests that wait for a Qt interface to update.',
        'detail' => 'The pull request updates the waitUntil example to use an explicit two-second timeout. It shows the matching exception message so someone debugging an asynchronous UI test can connect the failure to the timeout they set.',
        'links' => ['Read the pull request' => 'https://github.com/pytest-dev/pytest-qt/pull/672', 'pytest repository' => 'https://github.com/pytest-dev/pytest'],
    ],
];
