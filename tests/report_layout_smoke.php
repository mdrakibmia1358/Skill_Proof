<?php
// CLI-only layout fixture. Does not query a database or log a report.
if (PHP_SAPI !== "cli") { http_response_code(404); exit; }
require_once dirname(__DIR__)."/auth_system/report_layout.php";
if ($argc !== 2) { fwrite(STDERR, "Usage: php report_layout_smoke.php /path/to/layout-smoke.pdf\n"); exit(1); }
$developer=["full_name"=>"Synthetic layout test", "email"=>"layout@example.test", "github_username"=>"layout-example"];
$analysis=["analysis_id"=>999,"github_username"=>"layout-example","trust_score"=>64,"career_score"=>64,"total_repositories"=>5,"total_stars"=>0,"languages_detected"=>7,"analyzed_at"=>"2027-01-01 14:07:06"];
$names=["Git & GitHub","SQL","Documentation","Security Awareness","JavaScript","PHP","HTML","Testing","TypeScript","CSS","Python","Shell","DevOps"];
$values=[80,75,72,53,49,45,45,40,37,36,32,30,19];
$skills=[];
foreach ($names as $i=>$name) {
    $skills[]=["skill_name"=>$name,"score"=>$values[$i],"level"=>$i<3?"Good":"Low Evidence","status"=>$i<3?"Verified":"Low Evidence","evidence"=>"Synthetic layout test evidence, not an actual assessment. ".str_repeat("This sentence tests text wrapping and repeated table headings. ",3)."LongToken".str_repeat("abcdefgh",16)];
}
$skills[]=["skill_name"=>"No evidence","score"=>0,"level"=>"Low Evidence","status"=>"Low Evidence","evidence"=>"Synthetic zero score record; must still be displayed."];
$dimensions=[];
foreach (["Recent Activity"=>80,"Project Complexity"=>73,"Documentation Quality"=>72,"Repository Quality"=>64,"Career Readiness"=>64,"Developer Professionalism"=>57,"Security Awareness"=>53,"Testing Readiness"=>40,"DevOps Readiness"=>19] as $name=>$score) $dimensions[]=["dimension_name"=>$name,"score"=>$score];
$gaps=[["priority"=>"Medium","title"=>"Synthetic improvement item","description"=>"This is a synthetic paragraph used only for layout testing."]];
$pdf=sp_build_assessment_report($developer,$analysis,$skills,$dimensions,$gaps);
$pdf->Output("F",$argv[1]);
echo "Layout fixture created: ".$argv[1].PHP_EOL;
