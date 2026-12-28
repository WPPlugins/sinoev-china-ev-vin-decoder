<?php
/**
 * Server-side REST proxy for live SinoEV VIN factory pre-checks.
 */

defined( 'ABSPATH' ) || exit;

class SinoEV_VIN_REST {
	const NAMESPACE_SLUG = 'sinoev-vin/v1';
	const CACHE_PREFIX   = 'sinoev_vin_chk_';
	const CACHE_TTL      = 86400; // 24 hours.

	public static function register_routes() {
		register_rest_route(
			self::NAMESPACE_SLUG,
			'/check',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'handle_check' ),
				'permission_callback' => array( __CLASS__, 'verify_nonce' ),
				'args'                => array(
					'vin'  => array(
						'required'          => true,
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_text_field',
					),
					'lang' => array(
						'required'          => false,
						'type'              => 'string',
						'default'           => 'en',
						'sanitize_callback' => 'sanitize_text_field',
					),
				),
			)
		);
	}

	public static function verify_nonce( WP_REST_Request $request ) {
		$nonce = $request->get_header( 'x_wp_nonce' );
		if ( ! $nonce ) {
			return new WP_Error( 'sinoev_vin_forbidden', __( 'Security check failed.', 'sinoev-china-ev-vin-decoder' ), array( 'status' => 403 ) );
		}
		if ( ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
			return new WP_Error( 'sinoev_vin_invalid_nonce', __( 'Invalid or expired security token.', 'sinoev-china-ev-vin-decoder' ), array( 'status' => 403 ) );
		}
		return true;
	}

	/**
	 * Allow-list and sanitize remote SinoEV API fields before caching or returning.
	 *
	 * @param array $payload Raw decoded JSON response from SinoEV API.
	 * @return array Sanitized response fields.
	 */
	public static function sanitize_api_payload( $payload ) {
		if ( ! is_array( $payload ) ) {
			return array(
				'status'               => '',
				'vehicle'              => array(),
				'chinaInsuranceRecord' => 'unknown',
				'unlockUrl'            => '',
			);
		}

		$allowed_statuses = array( 'eligible', 'unknown_power', 'unsupported' );
		$raw_status       = isset( $payload['status'] ) && is_scalar( $payload['status'] )
			? sanitize_key( (string) $payload['status'] )
			: '';
		$status           = in_array( $raw_status, $allowed_statuses, true ) ? $raw_status : '';

		$allowed_ins = array( 'found', 'missing', 'unknown' );
		$raw_ins     = isset( $payload['chinaInsuranceRecord'] ) && is_scalar( $payload['chinaInsuranceRecord'] )
			? sanitize_key( (string) $payload['chinaInsuranceRecord'] )
			: '';
		$ins         = in_array( $raw_ins, $allowed_ins, true ) ? $raw_ins : 'unknown';

		$unlock_url = '';
		if ( isset( $payload['unlockUrl'] ) && is_string( $payload['unlockUrl'] ) ) {
			$candidate = esc_url_raw( $payload['unlockUrl'], array( 'https' ) );
			$host      = $candidate ? strtolower( (string) wp_parse_url( $candidate, PHP_URL_HOST ) ) : '';
			if ( 'www.sinoev.net' === $host ) {
				$unlock_url = $candidate;
			}
		}

		$vehicle     = array();
		$raw_vehicle = ( isset( $payload['vehicle'] ) && is_array( $payload['vehicle'] ) ) ? $payload['vehicle'] : array();
		foreach ( array( 'model', 'reportedModel', 'power', 'cellMaker' ) as $text_key ) {
			if ( isset( $raw_vehicle[ $text_key ] ) && is_scalar( $raw_vehicle[ $text_key ] ) ) {
				$clean = sanitize_text_field( (string) $raw_vehicle[ $text_key ] );
				if ( '' !== $clean ) {
					$vehicle[ $text_key ] = $clean;
				}
			}
		}
		if ( isset( $raw_vehicle['capacityKwh'] ) && is_numeric( $raw_vehicle['capacityKwh'] ) ) {
			$kwh = round( (float) $raw_vehicle['capacityKwh'], 2 );
			if ( $kwh > 0 ) {
				$vehicle['capacityKwh'] = $kwh;
			}
		}
		if ( isset( $raw_vehicle['ratedKm'] ) && is_numeric( $raw_vehicle['ratedKm'] ) ) {
			$km = absint( $raw_vehicle['ratedKm'] );
			if ( $km > 0 ) {
				$vehicle['ratedKm'] = $km;
			}
		}

		$clean = array(
			'status'               => $status,
			'vehicle'              => $vehicle,
			'chinaInsuranceRecord' => $ins,
			'unlockUrl'            => $unlock_url,
		);

		if ( isset( $payload['recalls'] ) && is_array( $payload['recalls'] ) ) {
			$allowed_recalls = array( 'matched', 'none_matched' );
			$raw_recall_st   = isset( $payload['recalls']['status'] ) && is_scalar( $payload['recalls']['status'] )
				? sanitize_key( (string) $payload['recalls']['status'] )
				: '';
			$recall_status   = in_array( $raw_recall_st, $allowed_recalls, true ) ? $raw_recall_st : 'none_matched';

			$items = array();
			if ( isset( $payload['recalls']['items'] ) && is_array( $payload['recalls']['items'] ) ) {
				foreach ( array_slice( $payload['recalls']['items'], 0, 5 ) as $item ) {
					if ( is_array( $item ) && isset( $item['code'] ) && is_scalar( $item['code'] ) ) {
						$code = sanitize_text_field( (string) $item['code'] );
						if ( '' !== $code ) {
							$items[] = array( 'code' => $code );
						}
					}
				}
			}

			$clean['recalls'] = array(
				'status' => $recall_status,
				'items'  => $items,
			);
		}

		return $clean;
	}

	public static function handle_check( WP_REST_Request $request ) {
		$allowed_langs = array( 'en', 'de', 'ar', 'ru', 'pl', 'uk' );
		$raw_vin       = (string) $request->get_param( 'vin' );
		$raw_lang      = strtolower( substr( (string) $request->get_param( 'lang' ), 0, 2 ) );
		$lang          = in_array( $raw_lang, $allowed_langs, true ) ? $raw_lang : 'en';

		$analysis = SinoEV_VIN_Core::analyze( $raw_vin );
		if ( ! $analysis['canRunLiveCheck'] ) {
			return new WP_REST_Response(
				array(
					'ok'       => true,
					'offline'  => true,
					'analysis' => $analysis,
				),
				200
			);
		}

		$vin       = $analysis['normalized'];
		$cache_key = self::CACHE_PREFIX . md5( $vin . ':' . $lang );
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return new WP_REST_Response(
				array(
					'ok'        => true,
					'fromCache' => true,
					'analysis'  => $analysis,
					'data'      => $cached,
				),
				200
			);
		}

		$response = wp_remote_post(
			'https://www.sinoev.net/api/vin/check',
			array(
				'timeout' => 12,
				'headers' => array(
					'Content-Type' => 'application/json',
					'Accept'       => 'application/json',
					'User-Agent'   => 'SinoEV-VIN-WP/' . SINOEV_VIN_VERSION,
				),
				'body'    => wp_json_encode(
					array(
						'vin'  => $vin,
						'lang' => $lang,
					)
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return new WP_REST_Response(
				array(
					'ok'       => false,
					'code'     => 'network',
					'analysis' => $analysis,
				),
				502
			);
		}

		$status  = (int) wp_remote_retrieve_response_code( $response );
		$body    = (string) wp_remote_retrieve_body( $response );
		$payload = json_decode( $body, true );

		if ( 429 === $status ) {
			return new WP_REST_Response(
				array(
					'ok'                => false,
					'code'              => 'rate_limit',
					'retryAfterSeconds' => isset( $payload['retryAfterSeconds'] ) ? max( 1, absint( $payload['retryAfterSeconds'] ) ) : 600,
					'analysis'          => $analysis,
				),
				429
			);
		}

		if ( $status < 200 || $status >= 300 || ! is_array( $payload ) ) {
			return new WP_REST_Response(
				array(
					'ok'       => false,
					'code'     => ( 400 === $status || 422 === $status ) ? 'invalid' : 'temporary',
					'analysis' => $analysis,
				),
				$status >= 400 ? $status : 502
			);
		}

		$data_source   = isset( $payload['dataSource'] ) && is_scalar( $payload['dataSource'] )
			? sanitize_key( (string) $payload['dataSource'] )
			: '';
		$clean_payload = self::sanitize_api_payload( $payload );

		if ( 'eligible' === $clean_payload['status'] && 'simulated' !== $data_source ) {
			set_transient( $cache_key, $clean_payload, self::CACHE_TTL );
		}

		return new WP_REST_Response(
			array(
				'ok'        => true,
				'fromCache' => false,
				'analysis'  => $analysis,
				'data'      => $clean_payload,
			),
			200
		);
	}
}
