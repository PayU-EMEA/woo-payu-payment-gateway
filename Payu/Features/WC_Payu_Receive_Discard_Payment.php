<?php
declare( strict_types=1 );

namespace Payu\PaymentGateway\Features;

use OpenPayU_Exception;
use OpenPayU_Order;
use OpenPayuOrderStatus;
use Payu\PaymentGateway\Gateways\WC_Payu_Gateways;
use Payu\PaymentGateway\WC_Payu;
use WC_Order;
use WC_Order_Refund;

class WC_Payu_Receive_Discard_Payment {
	public static function init(): void {
		new self();
	}

	public function __construct() {
		add_action( 'woocommerce_order_item_add_action_buttons', [ $this, 'add_action_buttons' ], 10, 1 );
		add_action( 'admin_init', [ $this, 'handle_action' ] );
	}

	/**
	 * @param bool|WC_Order|WC_Order_Refund $order
	 */
	public function add_action_buttons( $order ): void {
		if ( ! ( $order instanceof WC_Order ) || ! current_user_can( 'edit_shop_orders' ) ) {
			return;
		}

		if ( $this->can_receive_or_discard( $order ) ) {
			$this->render_buttons( $order );
		}
	}

	public function handle_action(): void {
		$receive = isset( $_GET['receive-payment'] );
		$discard = isset( $_GET['discard-payment'] );

		if ( $receive === $discard ) {
			return;
		}

		// Legacy storage: post.php?post=ID, HPOS: admin.php?page=wc-orders&id=ID.
		$order_id = absint( $_GET['id'] ?? $_GET['post'] ?? 0 );
		if ( ! $order_id ) {
			return;
		}

		check_admin_referer( ( $receive ? 'payu_receive_payment_' : 'payu_discard_payment_' ) . $order_id );

		if ( ! current_user_can( 'edit_shop_orders' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to edit this order.', 'woo-payu-payment-gateway' ), 403 );
		}

		$order = wc_get_order( $order_id );
		if ( ! ( $order instanceof WC_Order ) ) {
			return;
		}

		if ( $this->can_receive_or_discard( $order ) ) {
			$user_nickname       = wp_get_current_user()->nickname;
			$payment_method_name = $order->get_payment_method();
			$payment_init        = WC_Payu_Gateways::gateways_list()[ $payment_method_name ]['class'];
			$payment             = new $payment_init;
			$payment->init_OpenPayU( $order->get_currency() );
			$transaction_id = $order->get_transaction_id();

			if ( $receive ) {
				try {
					OpenPayU_Order::statusUpdate( [
						'orderId'     => $transaction_id,
						'orderStatus' => OpenPayuOrderStatus::STATUS_COMPLETED
					] );
					$order->add_order_note(
						sprintf( __( '[PayU] User %s accepted payment', 'woo-payu-payment-gateway' ), $user_nickname )
					);
				} catch ( OpenPayU_Exception $e ) {
					$order->add_order_note(
						sprintf( __( '[PayU] Error "%s" occurred during accepted payment', 'woo-payu-payment-gateway' ), $e->getMessage() )
					);
				}
			} else {
				try {
					OpenPayU_Order::cancel( $transaction_id );
					$order->add_order_note(
						sprintf( __( '[PayU] User %s rejected payment', 'woo-payu-payment-gateway' ), $user_nickname )
					);
				} catch ( OpenPayU_Exception $e ) {
					$order->add_order_note(
						sprintf( __( '[PayU] Error "%s" occurred during rejected payment', 'woo-payu-payment-gateway' ), $e->getMessage() )
					);
				}
			}
		}

		wp_safe_redirect( $order->get_edit_order_url() );
		exit;
	}

	private function can_receive_or_discard( WC_Order $order ): bool {
		$payu_gateways = WC_Payu_Gateways::gateways_list();

		return isset( $payu_gateways[ $order->get_payment_method() ] )
		       && ! isset( get_option( 'payu_settings_option_name' )['global_repayment'] )
		       && ! WC_Payu::payu_status_available_in_wc_order( OpenPayuOrderStatus::STATUS_COMPLETED, $order )
		       && WC_Payu::payu_status_available_in_wc_order( OpenPayuOrderStatus::STATUS_WAITING_FOR_CONFIRMATION, $order );
	}

	private function render_buttons( WC_Order $order ): void {
		$edit_url    = $order->get_edit_order_url();
		$url_receive = wp_nonce_url(
			add_query_arg( 'receive-payment', 1, $edit_url ),
			'payu_receive_payment_' . $order->get_id()
		);
		$url_discard = wp_nonce_url(
			add_query_arg( 'discard-payment', 1, $edit_url ),
			'payu_discard_payment_' . $order->get_id()
		);

		printf( '<a href="%s" type="button" class="button receive-payment">%s</a><a href="%s" type="button" class="button discard-payment">%s</a>',
			esc_url( $url_receive ),
			esc_html__( 'Receive payment', 'woo-payu-payment-gateway' ),
			esc_url( $url_discard ),
			esc_html__( 'Discard payment', 'woo-payu-payment-gateway' )
		);
	}
}
