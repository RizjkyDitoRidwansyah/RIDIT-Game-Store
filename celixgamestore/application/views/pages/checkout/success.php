<div class="container">
	<div class="row mt-4">
		<div class="col">
			<div class="card">
				<h5 class="card-header">Checkout Success</h5>	
				<div class="card-body">
					<h4><strong>Order Number : <?= $content['invoice'] ?></strong></h4>
					<p>Thank you for shopping.</p>
					<br>
					<?php if(isset($content['snapToken'])): ?>
						<p>Please complete your payment:</p>
						<button id="pay-button" class="btn btn-success mb-3">Pay Now</button>
						
						<?php 
							$clientKey = $this->config->item('midtrans_client_key');
							$isProduction = $this->config->item('midtrans_is_production');
							$snapUrl = $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js';
						?>
						<script src="<?= $snapUrl ?>" data-client-key="<?= $clientKey ?>"></script>
						<script type="text/javascript">
							document.getElementById('pay-button').onclick = function(){
								snap.pay('<?= $content['snapToken'] ?>', {
									onSuccess: function(result){ 
										window.location.href = "<?= base_url('myorder/detail/' . $content['invoice']) ?>"; 
									},
									onPending: function(result){ 
										window.location.href = "<?= base_url('myorder/detail/' . $content['invoice']) ?>"; 
									},
									onError: function(result){ 
										alert("Payment failed!"); console.log(result); 
									},
									onClose: function(){ 
										console.log('Customer closed the popup without finishing the payment');
									}
								});
							};
						</script>
					<?php else: ?>
						<p>Please pass payment with the following procedures:</p>
						<ol>
							<li>Make payment to the account <strong>BCA 0123456789</strong> An. Gaming Store</li>
							<li>Include information with the order number <strong><?= $content['invoice'] ?></strong></li>
							<li>Total payment <strong>Rp. <?= number_format($content['total'], 0, ',', '.') ?></strong></li>
						</ol>
					<?php endif; ?>
					<p>If you have already made a payment, please send proof of transfer<a href="<?= base_url('myorder/detail/' . $content['invoice']) ?>"> to this link</a></p>
					<a href="<?= base_url('home') ?>" class="btn btn-primary btn-sm">Back</a>
				</div>
			</div>
		</div>
	</div>
</div>
