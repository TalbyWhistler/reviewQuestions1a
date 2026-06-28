<?php 
    
    /*
    create table reviewQuestions(
    uuid INT AUTO_INCREMENT PRIMARY KEY,
    chapter INT,
    questionNo INT,
    questionText varchar(255),
    answerText varchar(255));
    */


    function fetchQa($chapter)
    {
        $outputMessage='Fetch qa operations is working chapter is '.$chapter;
        return $outputMessage;
    }


    function submitQuestion($chapter,$question,$questionText)
    {
        include 'db_connect.php';
        
        $stmt=$conn->prepare("insert into reviewquestions (chapter,questionNo,questionText) values(?,?,?)");
        $stmt->bind_param("iis",$chapter,$question,$questionText);
        if ($stmt->execute())
            {
                return 'Record updated';
            }
            else 
                {
                    return 'Error updating record.';
                }
        
    }

    function submitAnswer($chapter,$question,$answerText)
    {
        include 'db_connect.php';
        $stmt=$conn->prepare("insert into reviewanswers (chapter,questionNo,answerText) values(?,?,?)");
        $stmt->bind_param("iis",$chapter,$question,$answerText);
        if ($stmt->execute())
            {
                return 'Record updated';
            }
            else 
                {
                    return 'Error updating record';
                }
    }

?>