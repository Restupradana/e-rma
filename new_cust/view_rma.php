<?php include "koneksi.php"; ?>

<!-- DataTables CSS + JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Table Container -->
<div class="table-responsive mt-3">
	<table id="rmaTable" class="table table-striped table-bordered table-sm" style="width:100%">
		<thead class="table-dark text-center">
			<tr>
				<th>Action</th>
				<th>RMA No.</th>
				<th>PO Number</th>
				<th>Customer PN</th>
				<th>TSE Part Number</th>
				<th>Model</th>
				<th>Machine SN</th>
				<th>Planar SN</th>
				<th>Weekcode</th>
				<th>Qty</th>
				<th>LOT ID</th>
				<th>DMC No</th>
				<th>Reject Code</th>
				<th>Reported Fault</th>
				<th>Upgrade</th>
				<th>Ship to Address</th>
				<th>Bill to Address</th>
				<th>TEC Reply</th>
				<th>Proceed Repair</th>
			</tr>
		</thead>
		<tbody></tbody>
	</table>
</div>

<!-- DataTables Init -->
<script>
	$(document).ready(function () {
		$('#rmaTable').DataTable({
			processing: true,
			serverSide: true,
			ajax: "data_rma_server.php",
			pageLength: 10,
			lengthMenu: [5, 10, 25, 50, 100],
			columns: [
				{ data: "action", orderable: false, searchable: false },
				{ data: "RMA_No" },
				{ data: "PO_Number" },
				{ data: "Customer_pn" },
				{ data: "TSE_pn" },
				{ data: "Model" },
				{ data: "Machine_sn" },
				{ data: "Planar_sn" },
				{ data: "Weekcode" },
				{ data: "Qty" },
				{ data: "lot_id" },
				{ data: "DMC_no" },
				{ data: "Reject_code" },
				{ data: "Reported_Fault" },
				{ data: "upgrade" },
				{ data: "Ship_to_Address" },
				{ data: "Bill_to_Address" },
				{ data: "TEC_Reply" },
				{ data: "Proceed_Repair" }
			],
			language: {
				search: "Cari:",
				lengthMenu: "Tampilkan _MENU_ entri",
				info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
				paginate: {
					previous: "Sebelumnya",
					next: "Berikutnya"
				}
			}
		});
	});
</script>
