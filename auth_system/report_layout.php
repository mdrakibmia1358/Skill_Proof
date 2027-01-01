<?php
// Layout-only helpers. Never queries a database or handles authentication.
if (realpath($_SERVER["SCRIPT_FILENAME"] ?? "") === __FILE__) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . "/vendor/fpdf.php";

function sp_report_text($value) {
    $text = (string) ($value ?? "");
    $text = str_replace(["\r\n", "\r", "\t"], ["\n", "\n", " "], $text);
    $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $text);
    if (function_exists("iconv")) {
        $converted = @iconv("UTF-8", "ISO-8859-1//TRANSLIT", $text);
        if ($converted !== false) return $converted;
    }
    // Core fonts cannot represent arbitrary Unicode; avoid emitting raw UTF-8.
    return preg_replace('/[^\x0A\x20-\x7E]/', '?', $text);
}

class SkillProofReportPDF extends FPDF {
    const NAVY = [16, 29, 55];
    const BLUE = [34, 92, 219];
    const TEAL = [18, 167, 160];
    const MUTED = [82, 100, 124];
    const LINE = [220, 228, 239];
    const SOFT = [244, 247, 251];
    const INK = [16, 30, 54];
    const LEFT = 14;
    const WIDTH = 182;
    const BOTTOM = 275;
    public $sectionLabel = "Assessment overview";
    private $columns = [37, 15, 25, 25, 80];

    function Header() {
        $this->SetFillColor(...self::NAVY);
        $this->Rect(0, 0, 210, 25, "F");
        $this->SetFillColor(255,255,255);
        $this->Rect(14,5,15,15,"F");
        $logo = __DIR__ . "/../assets/brand/skillproof-mark.png";
        if (is_file($logo)) {
            $this->Image($logo,15,6,13,13,"PNG");
        }
        $this->SetTextColor(255,255,255);
        $this->SetFont("Helvetica","B",15);
        $this->SetXY(32,5);
        $this->Cell(162,7,"SkillProof | Developer assessment",0,1);
        $this->SetFont("Helvetica","",9);
        $this->SetXY(32,13);
        $this->Cell(162,5,"Independent academic project",0,1);
        $this->SetFillColor(...self::TEAL);
        $this->Rect(14,25,182,1,"F");
        $this->SetXY(self::LEFT,31);
        $this->SetTextColor(...self::MUTED);
        $this->SetFont("Helvetica","B",9);
        $this->Cell(self::WIDTH,5,sp_report_text(strtoupper($this->sectionLabel)),0,1);
        $this->SetY(39);
    }

    function Footer() {
        $this->SetY(-17);
        $this->SetDrawColor(...self::LINE);
        $this->Line(14,$this->GetY(),196,$this->GetY());
        $this->SetY(-15);
        $this->SetFont("Helvetica","",8);
        $this->SetTextColor(...self::MUTED);
        $this->Cell(147,5,"Academic assessment estimate | Not a certification",0,0,"L");
        $this->Cell(35,5,"Page ".$this->PageNo()."/{nb}",0,1,"R");
    }

    function EnsureSpace($height) {
        if ($this->GetY()+$height > self::BOTTOM) $this->AddPage();
    }

    function Title($text) {
        $this->EnsureSpace(18);
        $this->SetFont("Helvetica","B",13);
        $this->SetTextColor(...self::INK);
        $this->Cell(0,7,sp_report_text($text),0,1);
        $this->SetDrawColor(...self::LINE);
        $this->Line(14,$this->GetY(),196,$this->GetY());
        $this->Ln(3);
    }

    function Paragraph($text,$size=10,$line=5,$color=self::MUTED) {
        $this->SetFont("Helvetica","",$size);
        $this->SetTextColor(...$color);
        $this->MultiCell(0,$line,sp_report_text($text),0,"L");
    }

    // Greedy wrap with explicit long-token breaks. Width includes FPDF cell padding.
    function WrapText($text,$width) {
        $result = [];
        foreach (explode("\n",sp_report_text($text)) as $para) {
            $words = preg_split('/ +/',trim($para),-1,PREG_SPLIT_NO_EMPTY);
            $line = "";
            foreach ($words as $word) {
                $candidate = $line === "" ? $word : $line." ".$word;
                if ($this->GetStringWidth($candidate) <= $width) {
                    $line = $candidate;
                    continue;
                }
                if ($line !== "") { $result[] = $line; $line = ""; }
                // Split long repository paths or arbitrary long words without truncation.
                while ($this->GetStringWidth($word) > $width) {
                    $take = 1;
                    while ($take < strlen($word) && $this->GetStringWidth(substr($word,0,$take+1)) <= $width) $take++;
                    $result[] = substr($word,0,$take);
                    $word = substr($word,$take);
                }
                $line = $word;
            }
            $result[] = $line;
        }
        return $result ?: [""];
    }

    function ScoreCards($items) {
        $this->EnsureSpace(28);
        $y=$this->GetY(); $w=42.5; $gap=4;
        foreach ($items as $i=>$item) {
            $x=self::LEFT+$i*($w+$gap);
            $this->SetFillColor(...self::SOFT);
            $this->SetDrawColor(...self::LINE);
            $this->Rect($x,$y,$w,24,"DF");
            $this->SetFillColor(...($i===2 ? self::TEAL : self::BLUE));
            $this->Rect($x,$y,1.3,24,"F");
            $this->SetXY($x+4,$y+4);
            $this->SetTextColor(...self::MUTED);
            $this->SetFont("Helvetica","B",8);
            $this->Cell($w-8,4,sp_report_text($item[0]),0,0);
            $this->SetXY($x+4,$y+10);
            $this->SetTextColor(...self::INK);
            $this->SetFont("Helvetica","B",20);
            $this->Cell($w-8,9,sp_report_text($item[1]),0,0);
        }
        $this->SetXY(self::LEFT,$y+28);
    }

    function Dimension($label,$score) {
        $this->EnsureSpace(9);
        $this->SetFont("Helvetica","",9);
        $this->SetTextColor(...self::INK);
        $y=$this->GetY();
        $lines=$this->WrapText($label,62);
        $h=max(7,count($lines)*4.4);
        $this->EnsureSpace($h);
        $y=$this->GetY();
        $this->SetXY(14,$y);
        $this->MultiCell(65,4.4,implode("\n",$lines),0,"L");
        $this->SetFillColor(...self::LINE);
        $this->Rect(82,$y+1.1,93,3.5,"F");
        $this->SetFillColor(...self::BLUE);
        $display=is_numeric($score)?(string)$score."%":"N/A";
        $this->Rect(82,$y+1.1,93*max(0,min(100,(float)$score))/100,3.5,"F");
        $this->SetXY(178,$y);
        $this->SetFont("Helvetica","B",9);
        $this->Cell(18,5,sp_report_text($display),0,0,"R");
        $this->SetXY(14,$y+$h);
    }

    function SkillHeader() {
        $this->EnsureSpace(12);
        $this->SetFont("Helvetica","B",8.7);
        $this->SetFillColor(...self::NAVY);
        $this->SetTextColor(255,255,255);
        $this->SetX(self::LEFT);
        foreach (["Skill","Score","Level","Status","Evidence from saved analysis"] as $i=>$label) {
            $this->Cell($this->columns[$i],8,$label,0,0,$i===1?"C":"L",true);
        }
        $this->Ln(8);
    }

    function SkillRow($row, $index) {
        $values=[$row["skill_name"]??"",isset($row["score"])?$row["score"]."%":"N/A",
            $row["level"]??"", $row["status"]??"", $row["evidence"]??""];
        $wrapped=[];
        $max=1;
        foreach ($values as $i=>$value) {
            $this->SetFont("Helvetica",$i===0||$i===1?"B":"",8.7);
            $wrapped[$i]=$this->WrapText($value,$this->columns[$i]-4);
            $max=max($max,count($wrapped[$i]));
        }
        $offset=0;
        $lh=4.1;
        while ($offset<$max) {
            // Keep normal rows together; split very long rows into page-sized chunks.
            $available=(int)floor((self::BOTTOM-$this->GetY()-3.2)/$lh);
            if ($available<1 || ($offset===0 && $max<=45 && $max>$available)) {
                $this->AddPage();
                $this->SkillHeader();
                $available=(int)floor((self::BOTTOM-$this->GetY()-3.2)/$lh);
            }
            $take=min($max-$offset,max(1,$available));
            $h=$take*$lh+3.2;
            $y=$this->GetY(); $x=self::LEFT;
            $this->SetDrawColor(...self::LINE);
            $this->SetFillColor(...($index%2===0 ? [255,255,255] : self::SOFT));
            foreach ($wrapped as $i=>$lines) {
                $w=$this->columns[$i];
                $this->Rect($x,$y,$w,$h,"DF");
                $this->SetFont("Helvetica",$i===0||$i===1?"B":"",8.7);
                $this->SetTextColor(...($i===1 ? self::BLUE : self::INK));
                $chunk=array_slice($lines,$offset,$take);
                if ($chunk) {
                    $this->SetXY($x+1,$y+1.6);
                    $this->MultiCell($w-2,$lh,implode("\n",$chunk),0,$i===1?"C":"L");
                }
                $x+=$w;
            }
            $this->SetXY(self::LEFT,$y+$h);
            $offset+=$take;
            if ($offset<$max) { $this->AddPage(); $this->SkillHeader(); }
        }
    }
}

function sp_build_assessment_report($developer,$analysis,$skills,$dimensions,$gaps) {
    $pdf=new SkillProofReportPDF();
    $pdf->SetMargins(14,39,14);
    $pdf->SetAutoPageBreak(true,22);
    $pdf->AliasNbPages();
    $pdf->SetTitle("SkillProof Developer Assessment");
    $pdf->SetAuthor("SkillProof Project Team");
    $pdf->AddPage();
    $pdf->SetFont("Helvetica","B",19);
    $pdf->SetTextColor(...SkillProofReportPDF::INK);
    $pdf->MultiCell(0,9,sp_report_text($developer["full_name"]??""),0,"L");
    $pdf->Paragraph("Email: ".($developer["email"]??"Not available"));
    $analyzed=$analysis["github_username"]??null;
    $registered=$developer["github_username"]??null;
    $pdf->Paragraph($analyzed?"GitHub (analyzed): ".$analyzed:"GitHub: ".($registered?: "Not connected"));
    if ($analyzed && $registered && $analyzed!==$registered) {
        $pdf->Paragraph("Registered GitHub username: ".$registered.". Saved scores refer to the analyzed account above.",9,4.5,[155,85,13]);
    }
    if (!empty($developer["bio"])) $pdf->Paragraph("Bio: ".$developer["bio"],9,4.5);
    $pdf->Ln(3);
    if (!$analysis) {
        $pdf->Title("No saved assessment");
        $pdf->Paragraph("This developer has not completed a GitHub analysis. No scores or evidence are available.");
    } else {
        // Values come directly from saved rows, never recalculate the score formulas.
        $repoQuality=null;
        foreach ($dimensions as $d) {
            if (($d["dimension_name"]??"")==="Repository Quality") $repoQuality=$d["score"]??null;
        }
        $pct=static function($v){return is_numeric($v)?$v."%":"N/A";};
        $verified=count(array_filter($skills,static function($s){return isset($s["score"]) && is_numeric($s["score"]) && $s["score"]>=60;}));
        $pdf->Title("Saved assessment scores");
        $pdf->ScoreCards([
            ["Trust score",$pct($analysis["trust_score"]??null)],
            ["Career readiness",$pct($analysis["career_score"]??null)],
            ["Repository quality",$pct($repoQuality)],
            ["Skills >= 60",(string)$verified]
        ]);
        $pdf->Paragraph("Repositories: ".($analysis["total_repositories"]??"N/A")."  |  Stars: ".($analysis["total_stars"]??"N/A")."  |  Languages: ".($analysis["languages_detected"]??"N/A"),9,4.5);
        $pdf->Paragraph("Last analyzed: ".($analysis["analyzed_at"]??"N/A")."  |  Analysis ID: ".($analysis["analysis_id"]??"N/A"),9,4.5);
        $pdf->Ln(3);
        $pdf->Title("Assessment dimensions");
        if (!$dimensions) $pdf->Paragraph("No saved dimension records are available.");
        foreach ($dimensions as $d) $pdf->Dimension($d["dimension_name"]??"",$d["score"]??null);
        $pdf->Ln(3);
        if ($gaps) {
            $pdf->Title("Learning gaps & recommendations");
            foreach ($gaps as $g) {
                $pdf->EnsureSpace(18);
                $pdf->SetTextColor(...SkillProofReportPDF::INK);
                $pdf->SetFont("Helvetica","B",10);
                $pdf->MultiCell(0,5,sp_report_text("[".($g["priority"]??"")."] ".($g["title"]??"")),0,"L");
                $pdf->Paragraph($g["description"]??"",9,4.5);
                $pdf->Ln(2);
            }
        }
    }
    $pdf->EnsureSpace(19);
    $pdf->Paragraph("Interpretation: this report reflects public GitHub evidence at the time of analysis. Scores are algorithmic estimates, not professional credentials or hiring guarantees. GitHub account ownership is not verified by this academic prototype.",9,4.5);
    if ($analysis && $skills) {
        $pdf->sectionLabel="Skill evidence detail";
        $pdf->AddPage();
        $pdf->Title("Skill score matrix");
        $pdf->Paragraph("All saved skill records are shown with their original scores, levels, status and evidence. The assessment status is not identity verification.",9,4.5);
        $pdf->Ln(3);
        $pdf->SkillHeader();
        foreach (array_values($skills) as $i=>$skill) $pdf->SkillRow($skill,$i);
    }
    return $pdf;
}
