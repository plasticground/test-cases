<?

$head = "";

$val_mid = "style='vertical-align: middle;'";
$val_table_top100 = "style='vertical-align: middle; text-align: center; font-weight:bold; background-color:#777; color:#fff; font-size: 83%;'";
$val_table_top = "style='vertical-align: middle; text-align: center; font-weight:bold; background-color:#555; color:#fff; font-size: 70%;'";
$val_table_top_pointer = "style='vertical-align: middle; text-align: center; font-weight:bold; background-color:#555; color:#fff; font-size: 70%; cursor: pointer;'";

$tr_color1 = "style='vertical-align: middle; background-color:#ccc;'";
$tr_color2 = "style='vertical-align: middle; background-color:#eee;'";

$echo_scrypt = "";

$echo = "<TABLE border=1 cellspacing=0 cellpadding=5 bordercolor='#ffffff' bordercolordark='#000000' bordercolorlight='#000000'>
	<TR onclick='showAll()'>
		<TD $val_table_top>Куратор</TD>
		<TD $val_table_top_pointer title='Показать все модельные ряды'>Производитель</TD>
		<TD $val_table_top>Специалист</TD>
	</TR>";

$max_id = @MYSQL_RESULT(@MYSQL_QUERY("SELECT MAX(`id`) as `max` FROM `base_contr_kurator`"), 0, "max");

$filterProdName = getFilterByProdName();
$showIndexOnLoad = null;

$result = @MYSQL_QUERY("SELECT * FROM `base_contr_kurator` WHERE `visible_mainlist`='1' ORDER BY `id` ASC");
if (!mysql_error() && @MYSQL_NUMROWS($result) > 0) {
	$result_list = array(); while($row = mysql_fetch_array($result)) $result_list[] = $row;
	foreach ($result_list as $val) {

		$fio_tmp = $val['fio']; $row_fio = explode("#", $fio_tmp); $row_fio_count = count($row_fio);
		$spec_tmp = $val['spec']; $row_spec = explode("#", $spec_tmp); $row_spec_count = count($row_spec);

		if ($row_fio_count > 1) {
			$fio_tmp = "";
			for ($iCount = 0; $iCount < $row_fio_count; $iCount++) {
				if (!empty($row_fio[$iCount])) $fio_tmp .= get_fio_info($row_fio[$iCount])."<br>";
			}
		} else {
			$fio_tmp = get_fio_info($fio_tmp);
		}

		if ($row_spec_count > 1) {
			$spec_tmp = "";
			for ($iCount = 0; $iCount < $row_spec_count; $iCount++) {
				if (!empty($row_spec[$iCount])) $spec_tmp .= getFioFromTelephon($row_spec[$iCount]);
				if (!empty($val['spec_date'])) {
					$row_spec_date = explode("#", $val['spec_date']);
					if (count($row_spec_date) > $iCount && !empty($row_spec_date[$iCount])) $spec_tmp .= " с ".$row_spec_date[$iCount];
				}
				$spec_tmp .= "<br>";
			}
		} else {
			$spec_tmp = getFioFromTelephon($spec_tmp);
			if (!empty($val['spec_date'])) {
				$row_spec_date = explode("#", $val['spec_date']);
				if (count($row_spec_date) > 0 && !empty($row_spec_date[0])) $spec_tmp .= " с ".$row_spec_date[0];
			}
		}

		$result_mod = @MYSQL_QUERY("SELECT * FROM `base_contr_kurator_prod` WHERE `id_firma`='".$val['id']."' AND `visible`='1' ORDER BY `name` ASC");

		if (!isset($tr_color) || $tr_color == "class='changebg'") $tr_color = "class='changebg3'"; else $tr_color = "class='changebg'";

		$echo .= "
		<TR id='tr_".$val['id']."' $tr_color onclick='show(".$val['id'].")'>
			<TD style='vertical-align: middle;'>
				".$fio_tmp."
			</TD>
			<TD style='vertical-align: middle; cursor: pointer;' title='".((mysql_error() || @MYSQL_NUMROWS($result_mod) == 0) ? "модельный ряд не найден" : "нажми, чтобы посмотреть модельный ряд...")."'>
				<b>".$val['name']."</b>
			</TD>
			<TD style='vertical-align: middle;'>
				".$spec_tmp."
			</TD>
		</TR>";

		if (!mysql_error() && @MYSQL_NUMROWS($result_mod) > 0) {

			
			$echo .= "<TR class='tr_mod_".$val['id']."' style='display: none; transition: all 0.5s ease;'><TD colspan=3><UL>";

			$result_list_mod = array(); while($row = mysql_fetch_array($result_mod)) $result_list_mod[] = $row;
			foreach ($result_list_mod as $val_mod) {

				$echo .= "<li class='li_mod_".$val['id']."' style='transition: all 0.1s ease;'>".$val_mod['name'];

			}

			$echo .= "</UL></TD></TR>";

		}

		if (!$showIndexOnLoad && $filterProdName && $val['name'] === $filterProdName) {
			$showIndexOnLoad = $val['id'];
		}
	}

	if (isCorrectIndex($showIndexOnLoad, $max_id)) {
		showWhenLoaded($showIndexOnLoad, $echo_scrypt);
	}
}

function isCorrectIndex($index, $max_id)
{
	return $index
		&& (is_int($index) || (is_string($index) && ctype_digit($index)))
		&& $index <= $max_id;
}

function getFilterByProdName()
{
	return "Markes";
}

function showWhenLoaded($index, &$echo_scrypt)
{
	$echo_scrypt .= "<script type='text/javascript'>document.addEventListener('DOMContentLoaded', function() { show(". $index .") });</script>";
}

$echo .= "</TABLE>";

$echo  = getHeadLK("", "Список кураторов и специалистов продукции")."
		<div class='center'>
			<br>
			<center>
			$echo
			</center>
			<br><br><br><br><br>
		</div>

		<script src='./js/jquery/1.7.2/jquery.min.js'></script>
		$echo_scrypt
		<script type='text/javascript'>

			function show(index) {

				IS_SHOW_ALL = false;
				
				for (i = 0; i <= ".$max_id."; i++) {
						try {
							if (i != index && $('.tr_mod_' + i).css('display') != 'none') { 
								$('.tr_mod_' + i).css('display', 'none');
							}
						} catch(e) {}
				}

				if ($('.tr_mod_' + index).css('display') == 'none') {
					$('.li_mod_' + index).css('font-size', '0%');
					$('.tr_mod_' + index).css('opacity', '0');
					setTimeout(() => { $('.tr_mod_' + index).css('transform', 'translateY(0%)'); $('.tr_mod_' + index).css('opacity', '100'); $('.li_mod_' + index).css('font-size', '100%'); }, 1);
					$('.tr_mod_' + index).css('display', 'table-row');
				} else {
					$('.li_mod_' + index).css('font-size', '0%');
					$('.tr_mod_' + index).css('opacity', '0');
					setTimeout(() => { $('.tr_mod_' + index).css('display', 'none'); }, 100);
				}
			}

			IS_SHOW_ALL = false;

			function showAll() {
				for (i = 0; i <= ".$max_id."; i++) {
					try { 
						if (IS_SHOW_ALL) 
							$('.tr_mod_' + i).css('display', 'none');
						else 
							$('.tr_mod_' + i).css('display', 'table-row'); 
					} catch(e) {}
				}
				IS_SHOW_ALL = !IS_SHOW_ALL;
			}

		</script>
";


$res_value .= $echo.$echo_scrypt;

?>
