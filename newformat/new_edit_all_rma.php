<!DOCTYPE html>
<html>

<head>
	<link rel="stylesheet" href="js/jquery-ui.css" type="text/css" />
	<script src="js/jquery-1.10.2.js" type="text/javascript"></script>
	<script src="js/jquery-ui.js" type="text/javascript"></script>
	<script>
		$(function() {
			$("#datepicker").datepicker();
		});
	</script>

	<style>
		/* Style Anda tetap */
		body {
			background-position: center center !important;
			background-repeat: no-repeat !important;
			background-attachment: fixed;
		}

		ul {
			list-style-type: none;
			margin: 0;
			padding: 0;
			overflow: hidden;
			background-color: #333;
		}

		li {
			float: left;
		}

		li a,
		.dropbtn {
			display: inline-block;
			color: white;
			text-align: center;
			padding: 14px 16px;
			text-decoration: none;
		}

		li a:hover,
		.dropdown:hover .dropbtn {
			background-color: red;
		}

		li.dropdown {
			display: inline-block;
		}

		.dropdown-content {
			display: none;
			position: absolute;
			background-color: #f9f9f9;
			min-width: 160px;
			box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
			z-index: 1;
		}

		.dropdown-content a {
			color: black;
			padding: 12px 16px;
			text-decoration: none;
			display: block;
			text-align: left;
		}

		.dropdown-content a:hover {
			background-color: #f1f1f1
		}

		.dropdown:hover .dropdown-content {
			display: block;
		}

		table {
			border-collapse: collapse;
		}

		th,
		td {
			padding: 8px;
			font-size: 90%;
		}

		tr:nth-child(even) {
			background-color: #f2f2f2
		}

		th {
			background-color: #4CAF50;
			color: white;
		}
	</style>
</head>

<body>
	<?php include __DIR__ . '/../header.php'; ?>
	<br>
	<?php
	include __DIR__ . '/../koneksi.php';

	$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

	$query = mysqli_query($conn, "SELECT * FROM new_tb_all_rma WHERE id='$id'");

	if (!$query || mysqli_num_rows($query) == 0) {
		echo "Data tidak ditemukan.";
		exit;
	}
	?>

	<form action="new_update_rma.php" method="post" name="postform" enctype="multipart/form-data">
		<table border="0" width="90%">
			<?php while ($row = mysqli_fetch_array($query)) { ?>
				<input type="hidden" name="id" value="<?php echo $id; ?>" />

				<tr>
					<th colspan="3" align="left">UPDATE DATA RMA</th>
				</tr>

				<tr>
					<td>RMA No</td>
					<td colspan="2"><input type="text" name="RMA_No" value="<?php echo $row['RMA_No']; ?>" readonly /></td>
				</tr>
				<tr>
					<td>Receiving Date</td>
					<td colspan="2"><input type="date" name="RECEIVING_DATE" size="15" value="<?php echo $row['RECEIVING_DATE']; ?>" />
						<a href="javascript:void(0)" onClick="if(self.gfPop)gfPop.fPopCalendar(document.postform.RECEIVING_DATE);return false;"></a>
					</td>
				</tr>
				<tr>
					<td>Customer P/No.</td>
					<td colspan="2"><input type="text" name="Customer_pn" value="<?php echo $row['Customer_pn']; ?>" /></td>
				</tr>
				<tr>
					<td>TEC P/No.</td>
					<td colspan="2"><input type="text" name="TSE_pn" value="<?php echo $row['TSE_pn']; ?>" /></td>
				</tr>
				<tr>
					<td>Model</td>
					<td colspan="2"><input type="text" name="Model" value="<?php echo $row['Model']; ?>" /></td>
				</tr>
				<tr>
					<td>Machine SN</td>
					<td colspan="2"><input type="text" name="Machine_sn" value="<?php echo $row['Machine_sn']; ?>" readonly /></td>
				</tr>
				<tr>
					<td>PCBA SN</td>
					<td colspan="2"><input type="text" name="Planar_sn" value="<?php echo $row['Planar_sn']; ?>" /></td>
				</tr>
				<?php
				// Format Weekcode agar cocok untuk input type=date
				$weekcode_raw = $row['Weekcode'];
				$weekcode_formatted = '';

				if (!empty($weekcode_raw)) {
					// Coba parse dari format MM/DD/YYYY ke Y-m-d
					$date = DateTime::createFromFormat('m/d/Y', $weekcode_raw);
					if ($date) {
						$weekcode_formatted = $date->format('Y-m-d');
					}
				}
				?>
				<tr>
					<td>Mfg Date</td>
					<td colspan="2"><input type="date" name="Weekcode" value="<?php echo $weekcode_formatted; ?>" /></td>
				</tr>

				<tr>
					<td>Reported Fault</td>
					<td align='left' colspan="2">
						<textarea rows='4' cols='45' name='Reported_Fault'><?php echo $row['Reported_Fault']; ?></textarea>
					</td>
				</tr>
				<tr>
					<td>FW Version</td>
					<td>
						Boot: <input type="text" name="boot" value="<?php echo $row['boot']; ?>" />
						<br />
						Main: <input type="text" name="main" value="<?php echo $row['main']; ?>" />
					</td>
				</tr>

				<tr>
					<td>Visual Inspection Result</td>
					<td align='left' colspan="2">
						<textarea rows='4' cols='45' name='visual_check'><?php echo $row['visual_check']; ?></textarea>
					</td>
				</tr>
				<tr>
					<td>Configuration Print</td>
					<td colspan="2">
						Receipt Length/Character Print: <input type="text" name="receipt_length" value="<?php echo $row['receipt_length']; ?>" />
						<br>
						Knife Cut: <input type="text" name="knife_cut" value="<?php echo $row['knife_cut']; ?>" />
						<br>
						Hours On: <input type="text" name="hours_on" value="<?php echo $row['hours_on']; ?>" />
						<br>
						Sensor Setting: <input type="text" name="sensor_setting" value="<?php echo $row['sensor_setting']; ?>" />
					</td>
				</tr>

				<tr>
					<td>Functional Verification Result</td>
					<td colspan="2">
						Online Test (With USB/ LAN Connection): <input type="text" name="online" value="<?php echo $row['online']; ?>" />
						<br>
						Offline Test : <input type="text" name="offline" value="<?php echo $row['offline']; ?>" />
					</td>
				</tr>

				<tr>
					<td>Repair Action</td>
					<td align='left' colspan="2">
						<textarea rows='8' cols='50' name='Repair_Action'><?php echo $row['Repair_Action']; ?></textarea>
					</td>
				</tr>

				<tr>
					<td>EC Upgrade Items</td>
					<td colspan="2"><input type="text" name="EC_Upgrade_Items" value="<?php echo $row['EC_Upgrade_Items']; ?>" /></td>
				</tr>

				<tr>
					<td>Verification after Repair</td>
					<td colspan="2">
						Visual Inspection:
						<label>
							<input type="radio" name="visual_inspection" value="Pass" <?php if ($row['visual_inspection'] == 'Pass') echo 'checked'; ?>> Pass
						</label>
						<label>
							<input type="radio" name="visual_inspection" value="Failed" <?php if ($row['visual_inspection'] == 'Failed') echo 'checked'; ?>> Failed
						</label>
						<br>

						Functional Test:
						<label>
							<input type="radio" name="functional_test" value="Pass" <?php if ($row['functional_test'] == 'Pass') echo 'checked'; ?>> Pass
						</label>
						<label>
							<input type="radio" name="functional_test" value="Failed" <?php if ($row['functional_test'] == 'Failed') echo 'checked'; ?>> Failed
						</label>
					</td>
				</tr>

				<tr>
					<td>Root Cause</td>
					<td colspan="2"><input type="text" name="root_cause" value="<?php echo $row['root_cause']; ?>" /></td>
				</tr>

				<tr>
					<td>New S/No.</td>
					<td colspan="2">
						New PCBA S/No.: <input type="text" name="new_pcba_sn" value="<?php echo $row['new_pcba_sn']; ?>" />
						<br>
						New machine S/No. : <input type="text" name="new_machine_sn" value="<?php echo $row['new_machine_sn']; ?>" />
					</td>
				</tr>

				<tr>
					<td>Warranty Status</td>
					<td colspan="2">
						<label>
							<input type="radio" name="warranty" value="Warranty" <?php if ($row['warranty'] == 'Warranty') echo 'checked'; ?>> Warranty
						</label>
						<label>
							<input type="radio" name="warranty" value="Out of Warranty" <?php if ($row['warranty'] == 'Out of Warranty') echo 'checked'; ?>> Out of Warranty
						</label>
					</td>
				</tr>

				<tr>
					<td>Liability</td>
					<td colspan="2">
						<label>
							<input type="radio" name="Liability" value="TEC" <?php if ($row['Liability'] == 'TEC') echo 'checked'; ?>> TEC
						</label>
						<label>
							<input type="radio" name="Liability" value="Customer" <?php if ($row['Liability'] == 'Customer') echo 'checked'; ?>> Customer
						</label>
					</td>
				</tr>

				<tr>
					<td>Packaging</td>
					<td colspan="2">
						<label>
							<input type="radio" name="packaging" value="New" <?php if ($row['packaging'] == 'New') echo 'checked'; ?>> New
						</label>
						<label>
							<input type="radio" name="packaging" value="Recycle" <?php if ($row['packaging'] == 'Recycle') echo 'checked'; ?>> Recycle
						</label>
					</td>
				</tr>

				<tr>
					<td>Verify</td>
					<td colspan="2"><input type="text" name="verify" value="<?php echo $row['verify']; ?>" /></td>
				</tr>

				<tr>
					<td>ML Repair</td>
					<td colspan="2"><input type="text" name="ml_repair" value="<?php echo $row['ml_repair']; ?>" /></td>
				</tr>

				<tr>
					<td>PCB Repair</td>
					<td colspan="2"><input type="text" name="pcb_repair" value="<?php echo $row['pcb_repair']; ?>" /></td>
				</tr>

				<tr>
					<td>ML Test</td>
					<td colspan="2"><input type="text" name="ml_test" value="<?php echo $row['ml_test']; ?>" /></td>
				</tr>

				<tr>
					<td>PCB Test</td>
					<td colspan="2"><input type="text" name="pcb_test" value="<?php echo $row['pcb_test']; ?>" /></td>
				</tr>

				<tr>
					<td>Pack</td>
					<td colspan="2"><input type="text" name="pack" value="<?php echo $row['pack']; ?>" /></td>
				</tr>

				<tr>
					<td>Total</td>
					<td colspan="2"><input type="text" name="total" value="<?php echo $row['total']; ?>" /></td>
				</tr>

				<tr>
					<td>Attach Picture</td>
					<td colspan="2">
						<input type="file" name="Attach_Picture" accept="image/*">
						<?php if (!empty($row['Attach_Picture'])): ?>
							<br>
							<img src="../upload/<?php echo htmlspecialchars($row['Attach_Picture']); ?>"
								alt="Existing Attachment"
								style="max-width:150px; max-height:150px;">
						<?php endif; ?>
					</td>
				</tr>

				<?php
				$selected_defect_cat = $row['defect_cat'] ?? '';

				?>

				<tr>
					<td>Defect Category</td>
					<td colspan="2">
						<select name="defect_cat" id="defect_cat" required>
							<option value="">-- Pilih Kategori --</option>
							<option value="Part Defect" <?= $selected_defect_cat == 'Part Defect' ? 'selected' : '' ?>>Part Defect</option>
							<option value="Component Defective" <?= $selected_defect_cat == 'Component Defective' ? 'selected' : '' ?>>Component Defective</option>
							<option value="Customer mishandling" <?= $selected_defect_cat == 'Customer mishandling' ? 'selected' : '' ?>>Customer mishandling</option>
							<option value="Unrepairable" <?= $selected_defect_cat == 'Unrepairable' ? 'selected' : '' ?>>Unrepairable</option>
							<option value="Missort" <?= $selected_defect_cat == 'Missort' ? 'selected' : '' ?>>Missort</option>
						</select>
					</td>
				</tr>




				<tr>
					<td>Visual Checking</td>
					<td colspan="2">
						<label>
							<input type="radio" name="Visual_Checking" value="PASS" checked /> PASS
						</label>
						<label>
							<input type="radio" name="Visual_Checking" value="FAILED" /> FAILED
						</label>
					</td>
				</tr>
				<tr>
					<td>Functional Check</td>
					<td colspan="2">
						<label>
							<input type="radio" name="Functional_Check" value="PASS" checked /> PASS
						</label>
						<label>
							<input type="radio" name="Functional_Check" value="FAILED" /> FAILED
						</label>
					</td>
				</tr>

				<tr>
					<td>Suspected Cause</td>
					<td colspan="2"><input type="text" name="Suspected_Cause" value="<?php echo $row['Suspected_Cause']; ?>" /></td>
				</tr>

				<tr>
					<td>New Part Number</td>
					<td colspan="2"><input type="text" size="30" name="New_Part_Number" value="<?php echo $row['New_Part_Number']; ?>" /></td>
				</tr>

				<tr>
					<td>Repair By</td>
					<td colspan="2"><input type="text" size="30" name="repair_by" value="<?php echo $row['repair_by']; ?>" /></td>
				</tr>
				<tr>
					<td>Visual By</td>
					<td colspan="2"><input type="text" size="30" name="visual_by" value="<?php echo $row['visual_by']; ?>" /></td>
				</tr>
				<tr>
					<td>Offline test by</td>
					<td colspan="2"><input type="text" size="30" name="off_test" value="<?php echo $row['off_test']; ?>" /></td>
				</tr>
				<tr>
					<td>online test by</td>
					<td colspan="2"><input type="text" size="30" name="on_test" value="<?php echo $row['on_test']; ?>" /></td>
				</tr>

				<tr>
					<td>PCBA Test Results</td>
					<td colspan="2">
						<label>
							<input type="radio" name="PCBA_test_results" value="Pass" <?php if ($row['PCBA_test_results'] == 'Pass') echo 'checked'; ?>> Pass
						</label>
						<label>
							<input type="radio" name="PCBA_test_results" value="Failed" <?php if ($row['PCBA_test_results'] == 'Failed') echo 'checked'; ?>> Failed
						</label>
					</td>
				</tr>


				<tr>
					<td>Status</td>
					<td colspan="2">
						<input type="radio" name="status" value="Open" <?php if ($row['status'] == 'Open') echo 'checked'; ?>>Open
						<input type="radio" name="status" value="Close" <?php if ($row['status'] == 'Close') echo 'checked'; ?>>Close
						<input type="radio" name="status" value="Pending Report" <?php if ($row['status'] == 'Pending Report') echo 'checked'; ?>>Pending Report
					</td>
				</tr>

				<tr>
					<td>&nbsp;</td>
					<td colspan="3"><input type="submit" value="Simpan" name="simpan" /></td>
				</tr>
			<?php
			}
			?>
		</table>
	</form>
	<iframe width=174 height=189 name="gToday:normal:calender/normal.js" id="gToday:normal:calender/normal.js" src="calender/ipopeng.htm" scrolling="no" frameborder="0" style="visibility:visible; z-index:999; position:absolute; top:-500px; left:-500px;">
	</iframe>
</body>

</html>