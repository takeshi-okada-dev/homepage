<?php
/* ファイルの最終更新日時に基づいてクエリパラメータを生成
-------------------------------------------------------*/
// img用 ファイル名(xx.xx)で指定 第二引数はフォルダ名(任意)
function imgdir($img,$folder = false){
	// 現在のファイルディレクトリを取得
	$slug = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

	// 第一パスを削除（homeを除去）
	$slug = preg_replace('/^\/home/', '', $slug);
	if($slug === '') {
		$slug = '/';
	}

	// フォルダ名指定なしの場合、現在のページのスラッグを返す
	if($folder == ''){
		if( $slug == '/404/' ) {
			$folder = '/404/';
		} elseif( $slug == '/' ) {
			$folder = '/top/';
		} else{
			$folder = $slug;
		};
	} else {
		$folder = '/'.$folder.'/';
	}

	$filePath = '/home/assets/images'.$folder.$img;
	$imgdirUri = $_SERVER['DOCUMENT_ROOT'].$filePath;
	$imgdir = $filePath.'?'.date("ymd-His", filemtime($imgdirUri));
	echo $imgdir;
}
?>