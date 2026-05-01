<?php
include 'config/db.php';
include 'includes/header.php';

$skills = ["php","html","css","javascript","java","python","mysql"];

$found = [];
$missing = [];
$percent = 0;
$jobs = [];

if(isset($_POST['analyze'])){

    $content = file_get_contents($_FILES['resume']['tmp_name']);
    $content = strtolower($content);

   
    foreach($skills as $skill){
        if(strpos($content, $skill) !== false){
            $found[] = $skill;
        } else {
            $missing[] = $skill;
        }
    }

    $foundCount = count($found);
    $total = count($skills);
    $missingCount = count($missing);

    $percent = ($total > 0) ? round(($foundCount / $total) * 100) : 0;

    
    if(!empty($found)){
        $result = $conn->query("SELECT * FROM jobs");

        while($job = $result->fetch_assoc()){

            $jobSkills = explode(",", strtolower($job['skills']));
            $match = count(array_intersect($found, $jobSkills));

            if($match > 0){
                $job['match'] = $match;
                $jobs[] = $job;
            }
        }

       
        usort($jobs, function($a, $b){
            return $b['match'] - $a['match'];
        });
    }
}
?>

<h2>Resume Analyzer</h2>

<div class="col-md-6">
<form method="POST" enctype="multipart/form-data" class="card p-4 shadow">

    <input type="file" name="resume" class="form-control mb-3" required>

    <button name="analyze" class="btn btn-dark w-100">Analyze</button>

</form>
</div>

<?php if(isset($_POST['analyze'])): ?>

<hr>

<div class="row">

    
    <div class="col-md-6">

        <h4>✅ Skills Found:</h4>
        <p><?php echo implode(", ", $found); ?></p>

        <h4>❌ Missing Skills:</h4>
        <p><?php echo implode(", ", $missing); ?></p>

        <h4>📊 Match Score:</h4>
        <h2 class="text-success"><?php echo $percent; ?>%</h2>

    </div>

  
    <div class="col-md-6 text-center">
        <canvas id="skillChart" width="250"></canvas>
    </div>

</div>

<hr>


<h3>💼 Recommended Jobs</h3>

<?php if(!empty($jobs)): ?>

    <?php foreach($jobs as $job): ?>

        <div class="card p-3 mb-2">
            <h5>
                <?php echo $job['title']; ?> 
                <span class="badge bg-success">
                    Match: <?php echo $job['match']; ?>
                </span>
            </h5>

            <p><b>Company:</b> <?php echo $job['company']; ?></p>
            <p><b>Skills:</b> <?php echo $job['skills']; ?></p>

            <a href="apply_job.php?id=<?php echo $job['id']; ?>" class="btn btn-primary btn-sm">
                Apply
            </a>
        </div>

    <?php endforeach; ?>

<?php else: ?>

<div class="alert alert-warning">
    No matching jobs found from your resume
</div>

<?php endif; ?>

<?php endif; ?>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
<?php if(isset($_POST['analyze'])): ?>

const ctx = document.getElementById('skillChart');

new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Found Skills', 'Missing Skills'],
        datasets: [{
            data: [<?php echo $foundCount; ?>, <?php echo $missingCount; ?>],
            backgroundColor: ['#28a745', '#dc3545']
        }]
    }
});

<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>