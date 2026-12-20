<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once APPPATH.'controllers/fpdf/fpdf.php';

// Liste des unités au format PDF (A4 paysage) pour l'espace de validation du recensement.
// Chargée par require_once (pas par $this->load->library) : le constructeur prend des paramètres FPDF.
class RecensementPdf extends FPDF
{
	public $titre = '';
	public $sousTitre = '';
	private $colonnes = array();

	// FPDF ne gère que le Latin-1 / Windows-1252 avec ses polices de base
	public static function t($texte)
	{
		$texte = (string) $texte;
		$converti = @iconv('UTF-8', 'windows-1252//TRANSLIT', $texte);
		return $converti === false ? utf8_decode($texte) : $converti;
	}

	// $colonnes : liste de array(titre, largeur en mm, alignement)
	public function definirColonnes($colonnes)
	{
		$this->colonnes = $colonnes;
	}

	public function Header()
	{
		$this->SetFont('Helvetica', 'B', 13);
		$this->SetTextColor(5, 10, 45);
		$this->Cell(0, 7, self::t($this->titre), 0, 1, 'L');
		$this->SetFont('Helvetica', '', 9);
		$this->SetTextColor(90, 90, 90);
		$this->Cell(0, 5, self::t($this->sousTitre), 0, 1, 'L');
		$this->Ln(2);
		$this->enteteTableau();
	}

	public function Footer()
	{
		$this->SetY(-12);
		$this->SetFont('Helvetica', 'I', 8);
		$this->SetTextColor(120, 120, 120);
		$this->Cell(0, 6, self::t('Scoutisme Béninois — Recensement des unités — édité le '.date('d/m/Y à H:i')), 0, 0, 'L');
		$this->Cell(0, 6, self::t('Page '.$this->PageNo().' / {nb}'), 0, 0, 'R');
	}

	private function enteteTableau()
	{
		if(sizeof($this->colonnes) == 0) return;
		$this->SetFont('Helvetica', 'B', 8);
		$this->SetFillColor(5, 10, 45);
		$this->SetTextColor(255, 255, 255);
		$this->SetDrawColor(200, 200, 200);
		foreach ($this->colonnes as $c) {
			$this->Cell($c[1], 7, self::t($c[0]), 1, 0, 'C', true);
		}
		$this->Ln();
		$this->SetFont('Helvetica', '', 8);
		$this->SetTextColor(30, 30, 30);
	}

	// Ligne du tableau ; les cellules longues passent à la ligne, la ligne prend la hauteur de la plus haute
	public function ligne($valeurs, $remplir = false)
	{
		$hauteurLigne = 4;
		$nbLignes = 1;
		foreach ($this->colonnes as $i => $c) {
			$nbLignes = max($nbLignes, $this->nbLignes($c[1], self::t($valeurs[$i])));
		}
		$hauteur = $hauteurLigne * $nbLignes + 2;
		if($this->GetY() + $hauteur > $this->PageBreakTrigger){
			$this->AddPage($this->CurOrientation);
		}
		$this->SetFillColor(245, 245, 248);
		foreach ($this->colonnes as $i => $c) {
			$x = $this->GetX();
			$y = $this->GetY();
			$this->Rect($x, $y, $c[1], $hauteur, $remplir ? 'FD' : 'D');
			$this->SetXY($x, $y + 1);
			$this->MultiCell($c[1], $hauteurLigne, self::t($valeurs[$i]), 0, $c[2]);
			$this->SetXY($x + $c[1], $y);
		}
		$this->Ln($hauteur);
	}

	// Nombre de lignes qu'occupera un texte dans une MultiCell de largeur $largeur (algorithme du tutoriel FPDF)
	private function nbLignes($largeur, $texte)
	{
		$cw = &$this->CurrentFont['cw'];
		$wmax = ($largeur - 2 * $this->cMargin) * 1000 / $this->FontSize;
		$s = str_replace("\r", '', $texte);
		$nb = strlen($s);
		if($nb > 0 AND $s[$nb - 1] == "\n") $nb--;
		$sep = -1; $i = 0; $j = 0; $l = 0; $nl = 1;
		while($i < $nb){
			$c = $s[$i];
			if($c == "\n"){
				$i++; $sep = -1; $j = $i; $l = 0; $nl++;
				continue;
			}
			if($c == ' ') $sep = $i;
			$l += isset($cw[$c]) ? $cw[$c] : 500;
			if($l > $wmax){
				if($sep == -1){
					if($i == $j) $i++;
				}else{
					$i = $sep + 1;
				}
				$sep = -1; $j = $i; $l = 0; $nl++;
			}else{
				$i++;
			}
		}
		return $nl;
	}
}
