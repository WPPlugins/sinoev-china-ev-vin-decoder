<?php
/**
 * Auto-generated WMI table and pure offline China VIN decoder core.
 * Source: extensions/sinoev-vin/src/wmi-data.ts
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SinoEV_VIN_Core {

	public static function get_wmi_map() {
		return array(
		'LGX' => array( 'brand' => 'BYD', 'manufacturer' => 'BYD Auto Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'byd' ),
		'LC0' => array( 'brand' => 'BYD', 'manufacturer' => 'BYD Auto Industry Company Limited', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'byd' ),
		'L6T' => array( 'brand' => 'Zeekr / Geely', 'manufacturer' => 'Zhejiang Geely Holding Group', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'zeekr' ),
		'LB3' => array( 'brand' => 'Geely', 'manufacturer' => 'Zhejiang Geely Automobile Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'geely' ),
		'LW4' => array( 'brand' => 'Li Auto', 'manufacturer' => 'Li Auto Inc. (Beijing CHJ Automotive)', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'li-auto' ),
		'HLX' => array( 'brand' => 'Li Auto', 'manufacturer' => 'Li Auto Inc. (Independent MIIT H-prefix)', 'prefixFamily' => 'H', 'onlineSelfServe' => false, 'brandSlug' => 'li-auto' ),
		'LSJ' => array( 'brand' => 'MG / SAIC', 'manufacturer' => 'SAIC Motor Passenger Vehicle Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'mg' ),
		'L1N' => array( 'brand' => 'XPeng', 'manufacturer' => 'Guangzhou Xiaopeng Motors Technology Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'xpeng' ),
		'LMV' => array( 'brand' => 'XPeng', 'manufacturer' => 'XPeng Motors (Early Haima Production)', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'xpeng' ),
		'LNB' => array( 'brand' => 'Xiaomi / BAIC', 'manufacturer' => 'BAIC Motor / Beijing Automotive Group', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'xiaomi' ),
		'HXM' => array( 'brand' => 'Xiaomi', 'manufacturer' => 'Xiaomi Auto Technology Co., Ltd. (Independent MIIT H-prefix)', 'prefixFamily' => 'H', 'onlineSelfServe' => false, 'brandSlug' => 'xiaomi' ),
		'LJ1' => array( 'brand' => 'NIO / JAC', 'manufacturer' => 'Anhui Jianghuai Automobile Group (JAC / NIO)', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'nio' ),
		'HJN' => array( 'brand' => 'NIO', 'manufacturer' => 'NIO Technology (Anhui) Co., Ltd. (Independent MIIT H-prefix)', 'prefixFamily' => 'H', 'onlineSelfServe' => false, 'brandSlug' => 'nio' ),
		'LFV' => array( 'brand' => 'FAW-Volkswagen', 'manufacturer' => 'FAW-Volkswagen Automotive Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'volkswagen' ),
		'LSV' => array( 'brand' => 'SAIC Volkswagen', 'manufacturer' => 'SAIC Volkswagen Automotive Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'volkswagen' ),
		'LRW' => array( 'brand' => 'Tesla China', 'manufacturer' => 'Tesla (Shanghai) Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'tesla' ),
		'LVV' => array( 'brand' => 'Chery', 'manufacturer' => 'Chery Automobile Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'chery' ),
		'LVT' => array( 'brand' => 'Chery / Jetour', 'manufacturer' => 'Chery Automobile Co., Ltd. (Jetour & Commercial)', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'chery' ),
		'LFZ' => array( 'brand' => 'Leapmotor', 'manufacturer' => 'Zhejiang Leapmotor Technology Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'leapmotor' ),
		'LM8' => array( 'brand' => 'AITO / Seres', 'manufacturer' => 'Seres Automobile Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'aito' ),
		'LS6' => array( 'brand' => 'Changan / Deepal', 'manufacturer' => 'Chongqing Changan Automobile Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'deepal' ),
		'LS4' => array( 'brand' => 'Changan', 'manufacturer' => 'Chongqing Changan Automobile Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'changan' ),
		'LS5' => array( 'brand' => 'Changan', 'manufacturer' => 'Chongqing Changan Automobile Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'changan' ),
		'LTV' => array( 'brand' => 'FAW Toyota', 'manufacturer' => 'FAW Toyota Motor Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'toyota' ),
		'LVG' => array( 'brand' => 'GAC Toyota', 'manufacturer' => 'GAC Toyota Motor Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'toyota' ),
		'LHG' => array( 'brand' => 'GAC Honda', 'manufacturer' => 'GAC Honda Automobile Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'honda' ),
		'LVH' => array( 'brand' => 'Dongfeng Honda', 'manufacturer' => 'Dongfeng Honda Automobile Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'honda' ),
		'LNA' => array( 'brand' => 'GAC Aion', 'manufacturer' => 'GAC Aion New Energy Automobile Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'gac-aion' ),
		'LMG' => array( 'brand' => 'GAC Motor', 'manufacturer' => 'GAC Motor Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'gac-aion' ),
		'LGW' => array( 'brand' => 'GWM / Tank / Haval', 'manufacturer' => 'Great Wall Motor Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'gwm' ),
		'LDP' => array( 'brand' => 'Voyah / Dongfeng', 'manufacturer' => 'Dongfeng Motor Corporation (Voyah)', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => 'voyah' ),
		'LBV' => array( 'brand' => 'BMW Brilliance', 'manufacturer' => 'BMW Brilliance Automotive Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => '' ),
		'LE4' => array( 'brand' => 'Beijing Benz', 'manufacturer' => 'Beijing Benz Automotive Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => '' ),
		'LDC' => array( 'brand' => 'Dongfeng Peugeot-Citroen', 'manufacturer' => 'Dongfeng Peugeot-Citroen Automobile Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => '' ),
		'LZW' => array( 'brand' => 'Wuling / SGMW', 'manufacturer' => 'SAIC-GM-Wuling Automobile Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => '' ),
		'LGB' => array( 'brand' => 'Dongfeng Nissan', 'manufacturer' => 'Dongfeng Motor Co., Ltd. (Nissan)', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => '' ),
		'LFP' => array( 'brand' => 'FAW Hongqi / Bestune', 'manufacturer' => 'FAW Car Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => '' ),
		'LJD' => array( 'brand' => 'Yueda Kia', 'manufacturer' => 'Jiangsu Yueda Kia Motors Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => '' ),
		'LBE' => array( 'brand' => 'Beijing Hyundai', 'manufacturer' => 'Beijing Hyundai Motor Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => '' ),
		'LVS' => array( 'brand' => 'Changan Ford', 'manufacturer' => 'Changan Ford Automobile Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => '' ),
		'LSG' => array( 'brand' => 'SAIC GM', 'manufacturer' => 'SAIC General Motors Corp., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => '' ),
		'LDN' => array( 'brand' => 'Dongfeng', 'manufacturer' => 'Dongfeng Motor Corporation', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => '' ),
		'LN8' => array( 'brand' => 'China Manufacturer', 'manufacturer' => 'China Passenger Vehicle Manufacturer (LN8)', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => '' ),
		'LA9' => array( 'brand' => 'China Specialty EV', 'manufacturer' => 'China Low-Volume / Specialty EV Manufacturer (LA9)', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => '' ),
		'L2C' => array( 'brand' => 'Chery Jaguar Land Rover', 'manufacturer' => 'Chery Jaguar Land Rover Automotive Co., Ltd.', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => '' ),
		'LLV' => array( 'brand' => 'Lifan / Livan', 'manufacturer' => 'Chongqing Lifan / Livan Automotive', 'prefixFamily' => 'L', 'onlineSelfServe' => true, 'brandSlug' => '' ),
		);
	}

	public static function normalize( $raw ) {
		$s = preg_replace( '/[\s\x{200B}-\x{200D}\x{FEFF}\-\x{00B7}\x{2022}_:\/]+/u', '', (string) $raw );
		$s = function_exists( 'mb_strtoupper' ) ? mb_strtoupper( (string) $s, 'UTF-8' ) : strtoupper( (string) $s );
		$cyrillic = array(
			'А' => 'A',
			'В' => 'B',
			'С' => 'C',
			'Е' => 'E',
			'Н' => 'H',
			'К' => 'K',
			'М' => 'M',
			'О' => 'O',
			'Р' => 'P',
			'Т' => 'T',
			'Х' => 'X',
		);
		return strtr( $s, $cyrillic );
	}

	public static function is_sample_vin( $vin ) {
		$n = self::normalize( $vin );
		return (bool) (
			preg_match( '/^LTEST[A-HJ-NPR-Z0-9]{12}$/', $n ) ||
			preg_match( '/^LSAMPLE08[LMS]0(?:XXXXXX|000001|000002|000003)$/', $n )
		);
	}

	public static function check_digit( $vin ) {
		$n = self::normalize( $vin );
		if ( ! preg_match( '/^[A-HJ-NPR-Z0-9]{17}$/', $n ) ) {
			return null;
		}
		$translit = array(
			'A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'E' => 5, 'F' => 6, 'G' => 7, 'H' => 8,
			'J' => 1, 'K' => 2, 'L' => 3, 'M' => 4, 'N' => 5, 'P' => 7, 'R' => 9,
			'S' => 2, 'T' => 3, 'U' => 4, 'V' => 5, 'W' => 6, 'X' => 7, 'Y' => 8, 'Z' => 9,
		);
		$weights = array( 8, 7, 6, 5, 4, 3, 2, 10, 0, 9, 8, 7, 6, 5, 4, 3, 2 );
		$sum     = 0;
		for ( $i = 0; $i < 17; $i++ ) {
			$ch = $n[ $i ];
			if ( $ch >= '0' && $ch <= '9' ) {
				$val = ord( $ch ) - 48;
			} elseif ( isset( $translit[ $ch ] ) ) {
				$val = $translit[ $ch ];
			} else {
				return null;
			}
			$sum += $val * $weights[ $i ];
		}
		$rem = $sum % 11;
		return 10 === $rem ? 'X' : (string) $rem;
	}

	public static function decode_year( $char ) {
		$map = array(
			'A' => 2010, 'B' => 2011, 'C' => 2012, 'D' => 2013, 'E' => 2014, 'F' => 2015, 'G' => 2016, 'H' => 2017,
			'J' => 2018, 'K' => 2019, 'L' => 2020, 'M' => 2021, 'N' => 2022, 'P' => 2023, 'R' => 2024, 'S' => 2025,
			'T' => 2026, 'V' => 2027, 'W' => 2028, 'X' => 2029, 'Y' => 2030,
			'1' => 2001, '2' => 2002, '3' => 2003, '4' => 2004, '5' => 2005,
			'6' => 2006, '7' => 2007, '8' => 2008, '9' => 2009,
		);
		$k = strtoupper( (string) $char );
		return isset( $map[ $k ] ) ? $map[ $k ] : null;
	}

	public static function suggest_fix( $raw ) {
		$vin = self::normalize( $raw );
		if ( strlen( $vin ) !== 17 || self::is_sample_vin( $vin ) ) {
			return '';
		}
		if ( preg_match( '/[IOQ]/', $vin ) && preg_match( '/^L[A-Z0-9]{16}$/', $vin ) ) {
			$replaced = strtr( $vin, array( 'O' => '0', 'Q' => '0', 'I' => '1' ) );
			return preg_match( '/^L[A-HJ-NPR-Z0-9]{16}$/', $replaced ) ? $replaced : '';
		}
		if ( ! preg_match( '/^L[A-HJ-NPR-Z0-9]{16}$/', $vin ) ) {
			return '';
		}
		$expected = self::check_digit( $vin );
		if ( null !== $expected && $vin[8] === $expected ) {
			return '';
		}
		$pairs = array(
			'Z7' => 10, '7Z' => 10, 'Z2' => 10, '2Z' => 10, 'S5' => 10, '5S' => 10,
			'B8' => 10, '8B' => 10, 'G6' => 10, '6G' => 10, 'D0' => 10, '0D' => 10,
			'UV' => 9, 'VU' => 9, 'CG' => 9, 'GC' => 9, '17' => 9, '71' => 9,
			'1L' => 8, 'L1' => 8, 'EF' => 8, 'FE' => 8, 'PR' => 8, 'RP' => 8,
			'MN' => 8, 'NM' => 8, 'XY' => 8, 'YX' => 8, '38' => 8, '83' => 8,
		);
		$allowed = '0123456789ABCDEFGHJKLMNPRSTUVWXYZ';
		$wmi_map = self::get_wmi_map();
		$known   = isset( $wmi_map[ substr( $vin, 0, 3 ) ] );
		$best    = '';
		$best_s  = 0;

		for ( $i = 1; $i < 17; $i++ ) {
			if ( ( 1 === $i || 2 === $i ) && $known ) {
				continue;
			}
			$from = $vin[ $i ];
			for ( $a = 0; $a < strlen( $allowed ); $a++ ) {
				$to = $allowed[ $a ];
				if ( $to === $from ) {
					continue;
				}
				if ( 8 === $i && ! preg_match( '/^[0-9X]$/', $to ) ) {
					continue;
				}
				if ( $i >= 11 && ! ctype_digit( $to ) ) {
					continue;
				}
				$key = $from . $to;
				if ( ! isset( $pairs[ $key ] ) ) {
					continue;
				}
				$cand = substr_replace( $vin, $to, $i, 1 );
				$exp  = self::check_digit( $cand );
				if ( null !== $exp && $cand[8] === $exp ) {
					$score = $pairs[ $key ] + ( isset( $wmi_map[ substr( $cand, 0, 3 ) ] ) ? 5 : 0 );
					if ( $score > $best_s ) {
						$best_s = $score;
						$best   = $cand;
					}
				}
			}
		}
		return $best;
	}

	public static function analyze( $raw ) {
		$n         = self::normalize( $raw );
		$wmi_code  = strlen( $n ) >= 3 ? substr( $n, 0, 3 ) : '';
		$wmi_map   = self::get_wmi_map();
		$entry     = isset( $wmi_map[ $wmi_code ] ) ? $wmi_map[ $wmi_code ] : null;
		$year      = strlen( $n ) >= 10 ? self::decode_year( $n[9] ) : null;
		$h_wmis    = array( 'HXM' => true, 'HLX' => true, 'HJN' => true );

		if ( '' === $n ) {
			return array(
				'normalized'      => '',
				'status'          => 'empty',
				'wmiCode'         => '',
				'brand'           => '',
				'modelYear'       => null,
				'checkDigitValid' => false,
				'suggestion'      => '',
				'canRunLiveCheck' => false,
			);
		}

		if ( strlen( $n ) === 17 && preg_match( '/[IOQ]/', $n ) ) {
			$fix = self::suggest_fix( $n );
			return array(
				'normalized'      => $n,
				'status'          => 'forbidden_chars',
				'wmiCode'         => $wmi_code,
				'brand'           => $entry ? $entry['brand'] : '',
				'modelYear'       => $year,
				'checkDigitValid' => false,
				'suggestion'      => $fix,
				'canRunLiveCheck' => false,
			);
		}

		if ( strlen( $n ) !== 17 || ! preg_match( '/^[A-Z0-9]{17}$/', $n ) ) {
			return array(
				'normalized'      => $n,
				'status'          => 'incomplete',
				'wmiCode'         => $wmi_code,
				'brand'           => '',
				'modelYear'       => null,
				'checkDigitValid' => false,
				'suggestion'      => '',
				'canRunLiveCheck' => false,
			);
		}

		if ( isset( $h_wmis[ $wmi_code ] ) && preg_match( '/^[A-HJ-NPR-Z0-9]{17}$/', $n ) ) {
			$exp   = self::check_digit( $n );
			$valid = null !== $exp && $n[8] === $exp;
			return array(
				'normalized'      => $n,
				'status'          => 'h_prefix',
				'wmiCode'         => $wmi_code,
				'brand'           => $entry ? $entry['brand'] : $wmi_code,
				'modelYear'       => $year,
				'checkDigitValid' => $valid,
				'suggestion'      => '',
				'canRunLiveCheck' => false,
			);
		}

		if ( ! preg_match( '/^L[A-HJ-NPR-Z0-9]{16}$/', $n ) || self::is_sample_vin( $n ) ) {
			return array(
				'normalized'      => $n,
				'status'          => 'non_china',
				'wmiCode'         => $wmi_code,
				'brand'           => '',
				'modelYear'       => $year,
				'checkDigitValid' => false,
				'suggestion'      => '',
				'canRunLiveCheck' => false,
			);
		}

		$exp   = self::check_digit( $n );
		$valid = null !== $exp && $n[8] === $exp;
		return array(
			'normalized'      => $n,
			'status'          => $valid ? 'valid_l' : 'check_digit_warn_l',
			'wmiCode'         => $wmi_code,
			'brand'           => $entry ? $entry['brand'] : 'China L-VIN',
			'modelYear'       => $year,
			'checkDigitValid' => $valid,
			'suggestion'      => $valid ? '' : self::suggest_fix( $n ),
			'canRunLiveCheck' => true,
		);
	}
}
