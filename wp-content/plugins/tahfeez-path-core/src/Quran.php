<?php
namespace TahfeezPath\Core;
defined( 'ABSPATH' ) || exit;

// Verse counts from Tanzil Quran metadata (CC BY), see docs/M3-CHECKS.md.
const AYAT = array( 7, 286, 200, 176, 120, 165, 206, 75, 129, 109, 123, 111, 43, 52, 99, 128, 111, 110, 98, 135, 112, 78, 118, 64, 77, 227, 93, 88, 69, 60, 34, 30, 73, 54, 45, 83, 182, 88, 75, 85, 54, 53, 89, 59, 37, 35, 38, 29, 18, 45, 60, 49, 62, 55, 78, 96, 29, 22, 24, 13, 14, 11, 11, 18, 12, 12, 30, 52, 52, 44, 28, 28, 20, 56, 40, 31, 50, 40, 46, 42, 29, 19, 36, 25, 22, 17, 19, 26, 30, 20, 15, 21, 11, 8, 8, 19, 5, 8, 8, 11, 11, 8, 3, 9, 5, 4, 7, 3, 6, 3, 5, 4, 5, 6 );
const SAMPLE_HASH = '50f0c136d74c586981a7abaaad2192f6e51ae22d4d5d7ade67e717ec130cadfc';

function check_core( $ok ) {
	if ( ! $ok ) throw new \UnexpectedValueException();
}

function sample_mode() {
	return in_array( wp_get_environment_type(), array( 'local', 'development' ), true )
		&& ! defined( 'TP_QF_CLIENT_ID' ) && ! defined( 'TP_QF_CLIENT_SECRET' );
}

function qf_ready() {
	return defined( 'TP_QF_CLIENT_ID' ) && TP_QF_CLIENT_ID && defined( 'TP_QF_CLIENT_SECRET' ) && TP_QF_CLIENT_SECRET;
}

function mushaf_data() {
	if ( sample_mode() ) {
		$file = @file_get_contents( dirname( FILE ) . '/resources/fatihah.txt' );
		if ( ! $file || hash( 'sha256', $file ) !== SAMPLE_HASH ) return array();
		$data = array( 1 => array( 'name'=>'الفاتحة', 'pre'=>false ) );
		foreach ( array_slice( explode( "\n", $file ), 0, 7 ) as $i => $line ) {
			[ $chapter, $number, $text ] = explode( '|', $line );
			if ( '1' !== $chapter || (string) ( $i + 1 ) !== $number ) return array();
			$data[1]['verses'][ $number ] = $text;
		}
		return $data;
	}
	if ( ! qf_ready() ) return array();
	$copy = get_option( 'tp_qf_copy', array() );
	$data = verified_copy( $copy );
	if ( $data && $copy['time'] < time() - WEEK_IN_SECONDS && ! get_option( 'tp_qf_outage' ) ) return array();
	return $data;
}

function verified_copy( $copy ) {
	if ( ! is_array( $copy ) || ! is_array( $copy['data'] ?? null ) || ! is_string( $copy['token'] ?? null )
		|| ! is_int( $copy['version'] ?? null ) || ! is_int( $copy['until'] ?? null ) || ! is_int( $copy['time'] ?? null ) ) return array();
	$hash = $copy['hash'] ?? '';
	unset( $copy['hash'] );
	return hash( 'sha256', serialize( $copy ) ) === $hash ? $copy['data'] : array();
}

// Decode individual records to avoid retaining tens of thousands of word objects.
function core_snapshot( $json ) {
	check_core( preg_match( '/"records"\s*:\s*\[/', $json, $match, PREG_OFFSET_CAPTURE ) );
	$start = $offset = $match[0][1] + strlen( $match[0][0] );
	$data = array();
	$ids = array();
	$first = true;
	while ( true ) {
		$offset += strspn( $json, " \n\r\t", $offset );
		if ( ']' === ( $json[ $offset ] ?? '' ) ) break;
		if ( ! $first ) check_core( ',' === ( $json[ $offset++ ] ?? '' ) );
		$first = false;
		// Balanced objects, including nested mappings and escaped JSON strings.
		$pattern = '~\G\s*(\{(?:[^{}"]++|"(?:[^"\\\\]++|\\\\.)*+"|(?1))*+\})~';
		check_core( preg_match( $pattern, $json, $m, 0, $offset ) );
		$offset += strlen( $m[0] );
		$row = json_decode( $m[1], true, 32, JSON_THROW_ON_ERROR );
		$type = $row['record_type'] ?? '';
		check_core( $type && isset( $row['id'] ) );
		if ( 'chapter' === $type ) {
			$n = $row['chapter_number'] ?? 0;
			check_core( is_int( $n ) && isset( AYAT[ $n - 1 ] ) && ! isset( $data[ $n ]['name'] )
				&& $row['id'] === $n && ( $row['verses_count'] ?? null ) === AYAT[ $n - 1 ]
				&& ! empty( $row['name_arabic'] ) && is_string( $row['name_arabic'] )
				&& ( $row['bismillah_pre'] ?? null ) === ! in_array( $n, array( 1, 9 ), true ) );
			$data[ $n ]['name'] = $row['name_arabic'];
			$data[ $n ]['pre'] = $row['bismillah_pre'];
		} elseif ( 'verse' === $type ) {
			$n = $row['chapter_id'] ?? 0;
			$v = $row['verse_number'] ?? 0;
			$text = $row['text_uthmani'] ?? '';
			// The production quran_core:1 record for 20:1 has no combining marks.
			// Accept only the exact unmarked bytes verified at sequence 550879.
			$unmarked = 20 === $n && 1 === $v && is_string( $text )
				&& 'd870c52f0d17e60dd9a19be99d2eff54ff4049888fbd2ab5dd7829d68cbb4ef8' === hash( 'sha256', $text );
			check_core( is_int( $n ) && is_int( $v ) && $v > 0 && $v <= ( AYAT[ $n - 1 ] ?? 0 )
				&& ! isset( $data[ $n ]['verses'][ $v ] ) && ( $row['verse_key'] ?? '' ) === "$n:$v"
				&& is_string( $text ) && preg_match( '/\p{Arabic}/u', $text ) && ( $unmarked || preg_match( '/\p{M}/u', $text ) )
				&& ! preg_match( '/[<>&\x00-\x1f\x{fffd}]/u', $text ) );
			$data[ $n ]['verses'][ $v ] = $text;
			$ids[ $n ][ $v ] = $row['id'];
		}
	}
	$meta = json_decode( substr( $json, 0, $start ) . substr( $json, $offset ), true, 16, JSON_THROW_ON_ERROR );
	check_core( 'quran_core' === ( $meta['resource_group'] ?? '' ) && 1 === ( $meta['resource_id'] ?? null )
		&& 1 === ( $meta['schema_version'] ?? null ) && is_int( $meta['sync_sequence'] ?? null ) );
	$id = 0;
	ksort( $data );
	foreach ( AYAT as $i => $count ) {
		$n = $i + 1;
		check_core( isset( $data[ $n ]['name'] ) && count( $ids[ $n ] ?? array() ) === $count );
		ksort( $data[ $n ]['verses'] );
		for ( $v = 1; $v <= $count; ++$v ) check_core( $ids[ $n ][ $v ] === ++$id );
	}
	return array( 'data'=>$data, 'version'=>$meta['sync_sequence'] );
}

final class Foundation {
	private $token;
	private $expires = 0;

	private function authenticate() {
		$response = wp_remote_post( 'https://oauth2.quran.foundation/oauth2/token', array(
			'redirection'=>0, 'timeout'=>20,
			'headers'=>array( 'Authorization'=>'Basic ' . base64_encode( TP_QF_CLIENT_ID . ':' . TP_QF_CLIENT_SECRET ) ),
			'body'=>array( 'grant_type'=>'client_credentials', 'scope'=>defined( 'TP_QF_LEGACY' ) && TP_QF_LEGACY ? 'content' : 'content.sync.read' ),
		) );
		$status = (int) wp_remote_retrieve_response_code( $response );
		if ( ! $status || $status >= 429 ) throw new \RuntimeException( '', $status );
		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( 200 !== wp_remote_retrieve_response_code( $response ) || empty( $body['access_token'] ) || empty( $body['expires_in'] ) ) {
			throw new \RuntimeException( '', 401 );
		}
		$this->token = $body['access_token'];
		$this->expires = time() + (int) $body['expires_in'] - 60;
	}

	public function fetch( $path, $retry = true ) {
		check_core( preg_match( '~^/api/v4/resources/(sync\?[^\s#]+|snapshots/quran_core/1)$~D', $path ) );
		if ( time() >= $this->expires ) {
			$this->authenticate();
			$retry = false;
		}
		$response = wp_remote_get( 'https://apis.quran.foundation/content' . $path, array(
			'redirection'=>0, 'timeout'=>90, 'headers'=>array( 'x-auth-token'=>$this->token, 'x-client-id'=>TP_QF_CLIENT_ID ),
		) );
		$status = wp_remote_retrieve_response_code( $response );
		if ( 401 === $status && $retry ) {
			$this->expires = 0;
			return $this->fetch( $path, false );
		}
		if ( 404 === $status && 'snapshot_not_found' === ( json_decode( wp_remote_retrieve_body( $response ), true )['error']['code'] ?? '' ) ) {
			throw new \RuntimeException( 'withdrawn', 404 );
		}
		if ( 200 !== $status ) throw new \RuntimeException( '', (int) $status );
		return wp_remote_retrieve_body( $response );
	}
}

// Re-read the current singleton on any change, including row deletions. The
// snapshot sequence can be ahead of the checkpoint. Never substitute it for the token.
function sync_core( $fetch, $old, $bootstrap = false ) {
	if ( ! verified_copy( $old ) ) $old = array();
	$deleted = false;
	$resume = ! $bootstrap && ! empty( $old['token'] );
	$path = '/api/v4/resources/sync?resources=quran_core%3A1&' . ( $resume ? 'sync_token=' . rawurlencode( $old['token'] ) : 'bootstrap=true' );
	$changed = false;
	$required = $old['version'] ?? 0;
	$pages = 0;
	$snapshot = '/api/v4/resources/snapshots/quran_core/1';
	do {
		check_core( ++$pages <= 100 );
		try {
			$body = $fetch( $path );
		} catch ( \RuntimeException $e ) {
			if ( $resume && in_array( $e->getCode(), array( 400, 409, 410, 422 ), true ) ) return sync_core( $fetch, $old, true );
			throw $e;
		}
		$page = json_decode( $body, true, 64, JSON_THROW_ON_ERROR )['sync'] ?? array();
		check_core( is_array( $page['mutations'] ?? null ) && is_bool( $page['has_more'] ?? null ) && is_int( $page['sync_until_sequence'] ?? null ) );
		$until ??= $page['sync_until_sequence'];
		check_core( $until === $page['sync_until_sequence'] && $until >= ( $old['until'] ?? 0 ) );
		foreach ( $page['mutations'] as $event ) {
			check_core( 'quran_core' === ( $event['resource_group'] ?? '' ) && 1 === ( $event['resource_id'] ?? null ) );
			// The feed ceiling can include later events for unrelated resources.
			check_core( is_int( $event['sequence'] ?? null ) && $event['sequence'] >= 0 && $event['sequence'] <= $until );
			$required = max( $required, $event['sequence'] );
			if ( 'RESOURCE_DELETE' === ( $event['type'] ?? '' ) ) {
				$deleted = true;
				continue;
			}
			if ( in_array( $event['type'] ?? '', array( 'RESOURCE_CREATE', 'RESOURCE_INVALIDATE' ), true ) ) {
				$deleted = false;
				check_core( $snapshot === ( $event['snapshot_url'] ?? '' ) );
			} else {
				check_core( ! $deleted && $resume && in_array( $event['type'] ?? '', array( 'ROW_CREATE','ROW_UPDATE','ROW_DELETE' ), true ) );
			}
			$changed = true;
		}
		$path = $page['next_page_url'] ?? '';
		check_core( ! $page['has_more'] || ( is_string( $path ) && str_starts_with( $path, '/api/v4/resources/sync?' ) && empty( $page['next_sync_token'] ) ) );
	} while ( $page['has_more'] );
	check_core( ! empty( $page['next_sync_token'] ) && is_string( $page['next_sync_token'] ) );
	if ( $deleted ) return array();
	check_core( $resume || $changed );
	try {
		$copy = $changed ? core_snapshot( $fetch( $snapshot ) ) : $old;
	} catch ( \RuntimeException $e ) {
		if ( 'withdrawn' === $e->getMessage() ) return array();
		throw $e;
	}
	check_core( $copy['version'] >= $required );
	$copy['token'] = $page['next_sync_token'];
	$copy['until'] = $until;
	$copy['time'] = time();
	unset( $copy['hash'] );
	$copy['hash'] = hash( 'sha256', serialize( $copy ) );
	return $copy;
}
