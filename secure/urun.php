<?php
@set_time_limit(0);
@ini_set('memory_limit', '1024M');
$dbase = "urun";
$title = 'Ürün Yönetimi';
$listTitle = 'Ürünler';

if ($_GET['y'] == 'd') {
	updateItemOptions($_GET['ID']);
}
/*
$insertToForm = 'UrunFilitre';
$insertToFormDB = 'urun';
*/
$where = 'bakiyeOdeme=0' . (isset($_GET['stokaz']) ? ' AND stok <=' . (int) $_GET['stokaz'] : '');
$ozellikler = array(
	ekle => '1',
	baseid => 'ID',
	orderby => ((int) $_GET['stokaz'] ? 'stok' : 'ID'),
	ordersort => 'desc',
	excelLoad => 1,
	allowCopy => 1,
	moveProductCat => 1,
	help => 'http://yardim.shopphp.net/page.php?act=kategoriGoster&katID=258',
	faq => 'http://yardim.shopphp.net/page.php?act=kategoriGoster&katID=326',
);

$unlistTedarikciCode = !(bool)hq("select ID from urun where tedarikciCode != ''");

$icerik = 

array(
	/*
				array(isim=>'Ürün Tipi',
					  db=>'mod',
					  unlist=>true,
					  stil=>'simplepulldown',
					  align=>'left',
					  width=>50,
					  intab => 'genel',
					  simpleValues=>'|Satış Ürünü,ProductDesigner|Tasarım Ürünü'),

					  */
 

	array(
		isim => 'Meta Tag Description',
		disableFilter => true,
		unlist => true,
		maxlength => 320,
		multilang => true,
		db => 'metaDescription',
		stil => 'normaltext',
		intab => 'seo',
		gerekli => '0'
	),
	array(
		isim => 'Meta Tag Keywords',
		unlist => true,
		multilang => true,
		maxlength => 320,
		db => 'metaKeywords',
		info=> 'Virgül ile ayırın. Bu değer aynı zamanda Google Merchant servisinde custom label olarak gönderilir.',
		stil => 'normaltext',
		intab => 'seo',
		gerekli => '0'
	),

	array(
		isim => 'Etiketler',
		unlist => true,
		multilang => true,
		maxlength => 320,
		db => 'etiket',
		info=> 'Ör giriş : etiket türkçe1|etiket_turkce1,etiket türkçe2|etiket_turkce2,etiket türkçe3|etiket_turkce3',
		stil => 'normaltext',
		intab => 'seo',
		gerekli => '0'
	),
	array(
		isim => 'Google Adwords Labels',
		unlist => true,
		db => 'adwords',
		stil => 'normaltext',
		info=> 'Virgül ile ayırın. Girdiğiniz değerler g:adwords değeri olarak gönderilir. Eğer ayırdığınız kelime içerisinde : varsa, g:adwords olarak değil, ayırdığınız kelime ile gönderilir. Ör : material:Leather girerseniz g:material değeri leather olarak gönderilir.',
		intab => 'seo',
		gerekli => '0'
	),

	array(
		isim => 'Custom Title (Opsiyonel)',
		disableFilter => true,
		unlist => true,
		multilang => true,
		maxlength => 70,
		db => 'customTitle',
		stil => 'normaltext',
		info=>'Buraya bir veri girdiğimizde, site başlığı bu olur. Girmediğimizde site başlığı ürün bilgileri kullanılarak, <a href="s.php?f=seoAyarlari.php" target="seo">SEO Ayarlarında</a> girilen ürün başlık girişine göre oluşturulur.',
		intab => 'seo',
		gerekli => '0'
	),
	/*
				array(isim=>'Custom CanonicalURL (Opsiyonel)',
					  disableFilter=>true,
					  unlist=>true,
					  multilang=>true,
					  maxlength=>70,
					  db=>'customCanonicalURL',
					  stil=>'normaltext',
					  gerekli=>'0'),  
	 */   
	array(
		isim => 'Resim',
		db => 'resim',
		disableFilter => true,
		width => 50,
		stil => 'file',
		uploadto => 'images/urunler/',
		gerekli => '0',
		intab => 'gorsel'
	),
	/*
	array(
		isim => 'Ana Video',
		db => 'video1',
		disableFilter => true,
		stil => 'file',
		unlist => true,
		uploadto => 'images/urunler/',
		gerekli => '0',
		intab => 'gorsel'
	),
	*/
	array(
		isim => 'Ürün Adı',
		db => 'name',
		multilang => true,
		stil => 'normaltext',
		zorunlu => 1,
		width => 200,
		intab => 'genel'
	),
	array(
		isim => 'Tedarikci Firma',
		unlist => true,
		db => 'tedarikciID',
		simpleValues => (function_exists('urunTedarikciList') ? urunTedarikciList() : array()),
		stil => (function_exists('urunTedarikciList') ? 'simplepulldown' : 'normaltext'),
		intab => 'pazaryeri',
		gerekli => '0'
	),
	array(
		isim => 'Ürün Kodu',
		unlist => $unlistTedarikciCode,
		width => 70,
		db => 'tedarikciCode',
		stil => 'normaltext',
		intab => 'pazaryeri',
		info=>'Normal site kullanımlarında ürün kodu girişi zorunlu değildir. XML servisi veya Pazaryeri API kullanımları için, manuel girilen ürünlerde ürün kodu eklenmesi önerilir.',
		after=> '<div class="button-box"><input type="button" target="_self" name="" value="Rastgele Ürün Kodu Ekle" class="btn btn btn-secondary mobile-mb" onclick="$(\'#tedarikciCode\').val((Math.random() + 1).toString(36).substring(7).toUpperCase() + \'-'.($_GET['ID']?$_GET['ID']:hq("select (ID + 1) from urun order by ID desc limit 0,1")).'\'); return false;"></div>',
		gerekli => '0'
	),
	/*
	array(
		isim => 'Varsayılan Affilate Kazanç Oranı',
		disableFilter => true,
		db => 'affkar',
		unlist => true,
		stil => 'normaltext',
		intab => 'pazaryeri',
		gerekli => '1'
	),

	array(
		isim => 'Stok Log',
		db => 'slog',
		maxlength => 512,
		unlist => true,
		stil => 'textarea',
		intab => 'diger'
	),
		*/
	array(
		isim => 'Ürün Tıklama (Çoğul Hit)',
		db => 'hit',
		//	multilang => true,
		unlist => true,
		stil => 'normaltext',
		width => 226,
		intab => 'diger'
	),
	array(
		isim => 'Ürün Sepet Zaman Aşımı Sayısı',
		db => 'nsold',
		//	multilang => true,
		unlist => true,
		stil => 'normaltext',
		width => 226,
		intab => 'diger'
	),
	array(
		isim => 'Ürün Fatura Adı (Sadece Farklıysa)',
		db => 'faturaname',
		//	multilang => true,
		unlist => true,
		stil => 'normaltext',
		intab => 'diger'
	),
	array(
		isim => 'Barkod No',
		unlist => !(bool)hq("select ID from urun where gtin != ''"),
		info => 'GTIN numarası genellikle kutulu ürünlerin barkod gösteriminin yanında veya ürünün kutusunda ya da kitap ürünleri için kapak bölgesinde yer alır. Türkiye\'de yaygın olarak (%95) EAN-13 formatında olan GTIN numarası kullanılmaktadır. Özellikle pazaryeri entegrasyonu kullanımlarında bu girişin boş bırakılmaması gerekir.<br /><a href="https://support.google.com/merchants/answer/6219078?hl=tr" target="_blank">GTIN Nedir? / Google</a> | <a href="https://gs1.tobb.org.tr" target="_blank">GTIN Nedir? / TOBB</a>',
		after=> '<div class="button-box"><input type="button" target="_self" name="" value="Rastgele Barkod Ekle" class="btn btn btn-secondary mobile-mb" onclick="var val2 = Math.floor(100000010 + Math.random() * 899999999); $(\'#gtin\').val(\'869\' +  val2.toString() + getLastEan13Digit(\'869\' + val2.toString())); return false;"></div>',
		db => 'gtin',
		width => 70,
		maxlength => 16,
		stil => 'normaltext',
		intab => 'genel',
		gerekli => '0'
	),
	array(
		isim => 'SEO URL girişi',
		db => 'seo',
		info => 'Girilmezse, otomatik oluşturulur.',
		multilang => true,
		unlist => true,
		stil => 'normaltext',
		width => 226,
		intab => 'seo'
	),
	array(
		isim => 'Instagram URL',
		db => 'instagramURL',
		info => 'Instagram Feed Shop APP kullanan siteler içindir.',
		unlist => true,
		stil => 'normaltext',
		intab => 'pazaryeri'
	),
	/*
				array(isim=>'Custom URL<br />(Tıklandığındna farklı bir URLe yönlendirir.))',
					  db=>'customURL',
					  unlist=>true,
					  stil=>'normaltext',
					  width=>226),
					  
	 */
	/*
				array(isim=>'Ana Ürün',
					  db=>'parentID',
					  width=>269,
					  unlist=>true,
					  stil=>'dbpulldown',
					  dbpulldown_data =>array(db=>'urun',
					  						  base=>'ID',
											  name=>'name',
											  )),
	 */
	array(
		isim => 'Marka',
		db => 'markaID',
		zorunlu => 1,
		width=>80,
		stil => 'dbpulldown',
		after => '<div class="button-box"><input type="button" target="_self" name="" value="Hızlı Marka Ekle" class="btn btn btn-secondary mobile-mb" onclick="$(\'#brand-dialog-form\').modal(\'show\');"> <input type="button" target="_self" name="" value="Marka Düzenle" class="btn btn-warning mobile-mb" onclick="editBrand(); return false;"></div>',
		dbpulldown_data => array(
			db => 'marka',
			base => 'ID',
			name => 'name',
		),
		intab => 'genel'
	),


	array(
		isim => 'Kategori',
		db => 'catID',
		width => 200,
		zorunlu => 1,
		stil => 'dbpulldown',
		after => '<div class="button-box"><input type="button" target="_self" name="" value="Hızlı Kategori Ekle" class="btn btn btn-secondary mobile-mb" onclick="catDialogLoad(); $(\'#cat-dialog-form\').modal(\'show\');"> <input type="button" target="_self" name="" value="Kategori Düzenle" class="btn btn-warning mobile-mb" onclick="editCat(); return false;"></div>',
		dbpulldown_data => array(
			db => 'kategori',
			base => 'ID',
			name => 'namePath',
		),
		intab => 'genel'
	),
	array(
		isim => 'Ek Listeleme Kategorileri',
		db => 'virtualCatIDs',
		info=>'Seçtiğiniz kategoriyi tekrar burada seçmenize gerek yoktur. Burada ürün seçilen kategorisi dışında da listenmesini istediğiniz kategoriler seçebilirsiniz.',
	//	removeFromExcel => true,
		stil => 'multiplechoice',
		unlist => true,
		multiplechoice_data => array(
			db => 'kategori',
			base => 'ID',
			name => 'namePath',
		),
		intabKey => 'virtualCatIDs[]',
		intab => 'genel',
		gerekli => '0'
	),

	array(
		isim => 'Eşleşeceği Paket ID',
		unlist=>true,
		db => 'pakID',
		stil => 'dbpulldown',
		info => 'Bu girişi sadece pazaryerlerine gönderim yapılacak paketler için kullanın. Burada eşleşme yapılan ürün bilgileri, paket seçimine göre güncellenir.',
		dbpulldown_data => array(
			db => 'urunpaket',
			base => 'ID',
			name => 'name',
		),
		intab => 'genel'
	),

	array(
		isim => 'Rich Snippets İçin Ortalama Puan (Dinamik)',
		db => 'puan',
		unlist => true,
		info => 'Ürüne yorum yapılmazsa bu sayı geçerli olur. Yorum yapılırsa gerçek değer iletilir. Bu değer her yorum yapıldığında güncellenir.',
		stil => 'normaltext',
		intab => 'seo'
	),

	array(
		isim => 'Rich Snippets İçin Yorum Sayısı',
		db => 'reviewCount',
		unlist => true,
		info => 'Girilmezse, gerçek yorum sayısı iletilir.',
		stil => 'normaltext',
		intab => 'seo'
	),

	array(
		isim => 'Indexleme Pasif',
		db => 'noindex',
		intab => 'seo',
		info => 'İşaretlendiğinde ürün arama motorları tarafından indexlenmez.',
		stil => 'checkbox',
		unlist => true,
		gerekli => '0'
	),

	array(
		isim => 'Liste Bilgisi',
		db => 'listeDetay',
		multilang => true,
		unlist => true,
		stil => 'normaltext',
		intab => 'genel'
	),
	array(
		isim => 'Ön Detay',
		db => 'onDetay',
		maxlength => 512,
		unlist => true,
		stil => 'textarea',
		multilang => true,
		intab => 'genel'
	),
	array(
		isim => 'Özellikler',
		db => 'detay',
		stil => 'HTML',
		multilang => true,
		en => '450',
		boy => '150',
		unlist => true,
		intab => 'genel',
		after => (($_GET['y'] && ($shopphp_demo || siteConfig('openai_Key')))?'<div class="button-box" id="openai_urun"><input type="button" target="_self" name="" value="Otomatik Güncelle (ChatGPT)" class="btn btn btn-secondary mobile-mb" onclick="spOpenAI(\'urun\',\''.$_GET['ID'].'\')"> </div>':''),
		gerekli => '0',
	),
	array(
		isim => 'Özel Tab Başlık',
		info => 'Özel Tab, sadece ShopPHP altyapısındaki tab fonksiyonunu kullanan şablonlarda geçerlidir.',
		db => 'tabbaslik',
		multilang => true,
		unlist => true,
		stil => 'normaltext',
		intab => 'diger'
	),
	array(
		isim => 'Özel Tab İçerik',
		db => 'tabdetay',
		stil => 'HTML',
	//	removeFromExcel => true,
		multilang => true,
		en => '450',
		boy => '150',
		unlist => true,
		intab => 'diger',
		gerekli => '0',
	),

	array(
		isim => 'Paket Adet Seçimi',
		db => 'talepAdet',
		info => 'Her satıra başlık ve adet sayısı girilmesi gerekmektedir.<br />Örnek :<br />1 Kutu|10<br />2 Kutu|20<br />3 Kutu|30<br/><br/>Buraya girilen veriler, sepet adet değişimini sınırlar. Örneğin adetlerin 10 20 30 ad. girilmesi durumunda, ürüne ait sepet adeti bu sıra ile güncellenir.',
		unlist => true,
		stil => 'textarea',
		// multilang => true,
		rows => '4',
		cols => '64',
		intab => 'varyant'
	),
	array(
		isim => 'Talep Edilecek Diğer Seçim Fieldlar',
		db => 'talepSelect',
		info => 'Seçim başlığı için ilgili satır başında * olması gerekmektedir.<br />Örnek :<br />*Hediye Paketi<br/>Evet<br/>Hayır<br/>*Hediye Kime?<br/>Erkek<br/>Kadın<br /><span class="color-red">Not : Bu bir varyasyon seçimi değildir ve stok desteği yoktur. Stok desteği için bir üst satırdaki "Ürün Varsyasyonları" kısmı kullanılmalıdır.</span>',
		unlist => true,
		stil => 'textarea',
		multilang => true,
		rows => '4',
		cols => '64',
		intab => 'varyant'
	),
	array(
		isim => 'Talep Edilecek Yazılar',
		db => 'talepText',
		multilang => true,
		unlist => true,
		stil => 'textarea',
		info => 'Ürün sipariş verilirken bir veya birden fazla yazı talebi için kullanılır. Ör : <br/>*Alyans İsim 1 (Başına * eklenirse bu giriş zorunlu olur.)<br/>Alyans İsim 2<br/><span class="color-red">Girilen her satır farklı olmalıdır.</span>',
		// multilang => true,
		rows => '4',
		cols => '64',
		intab => 'varyant'
	),

	array(
		isim => 'Talep Edilecek Dosyalar',
		db => 'talepDosya',
		info => 'Ürün sipariş verilirken bir veya birden fazla resim talebi için kullanılır. Ör : <br/>Kupa Resim 1<br/>Kupa Resim 2<br/><span class="color-red">Girilen her satır farklı olmalıdır.</span>',
		unlist => true,
		stil => 'textarea',
		multilang => true,
		rows => '4',
		cols => '64',
		intab => 'varyant'
	),

	array(
		isim => 'Talep Edilecekler Kısmını Tüm Kategori ile Eşitle',
		db => 'talep-esitle',
		removeFromExcel => true,
		intab => 'varyant',
		unlist => true,
		stil => 'checkbox',
		width => 29,
		gerekli => '0'
	),
/*
	array(
		isim => 'Çiçeksepeti XML Resmi',
		db => 'resimc',
		width => 70,
		stil => 'file',
		uploadto => 'images/urunler/',
		gerekli => '0',
		intab => 'genel,gorsel'
	),
*/
	array(
		isim => 'Resim 2',
		db => 'resim2',
		stil => 'file',
		uploadto => 'images/urunler/',
		unlist => true,
		gerekli => '0',
		intab => 'gorsel'
	),
	array(
		isim => 'Resim 3',
		db => 'resim3',
		stil => 'file',
		uploadto => 'images/urunler/',
		unlist => true,
		gerekli => '0',
		intab => 'gorsel'
	),
	array(
		isim => 'Resim 4',
		db => 'resim4',
		stil => 'file',
		uploadto => 'images/urunler/',
		unlist => true,
		gerekli => '0',
		intab => 'gorsel'
	),
	array(
		isim => 'Resim 5',
		db => 'resim5',
		stil => 'file',
		uploadto => 'images/urunler/',
		unlist => true,
		gerekli => '0',
		intab => 'gorsel'
	),
	array(
		isim => 'Resim 6',
		db => 'resim6',
		stil => 'file',
		uploadto => 'images/urunler/',
		unlist => true,
		gerekli => '0',
		intab => 'gorsel'
	),
	array(
		isim => 'Resim 7',
		db => 'resim7',
		stil => 'file',
		uploadto => 'images/urunler/',
		unlist => true,
		gerekli => '0',
		intab => 'gorsel'
	),
	array(
		isim => 'Resim 8',
		db => 'resim8',
		stil => 'file',
		uploadto => 'images/urunler/',
		unlist => true,
		gerekli => '0',
		intab => 'gorsel'
	),
	array(
		isim => 'Resim 9',
		db => 'resim9',
		stil => 'file',
		uploadto => 'images/urunler/',
		unlist => true,
		gerekli => '0',
		intab => 'gorsel'
	),
	array(
		isim => 'Resim 10',
		db => 'resim10',
		stil => 'file',
		uploadto => 'images/urunler/',
		unlist => true,
		gerekli => '0',
		intab => 'gorsel'
	),
	/*
	array(
		isim => 'Ürün Bilgi Dosya',
		db => 'dosya',
		info=>'Ürüne ait PDF, ek bilgi resmi vs. yükleyebilirsiniz.',
		stil => 'file',
		uploadto => 'files/',
		unlist => true,
		'noresize'=>true,
		gerekli => '0',
		intab => 'gorsel'
	),
	*/
	array(
		isim => 'Ürün Birim',
		db => 'urunBirim',
		unlist => true,
		stil => 'simplepulldown',
		align => 'left',
		//  multilang=>true,
		width => 50,
		simpleValues => 'Ad.,Kg.,Lt.,Pkt.,Dmt.',
		intab => 'genel'
	),
	array(
		isim => 'Sepet Asgari Ürün Sayısı',
		defaultValue => '0',
		info => 'Eğer bir ürüne hem "Sepet Asgari Ürün Sayısı" hem de "Promosyon Ürünü" tanımlaması yapılırsa, o sipariş ürün sayısı sonrasında ürün sepet otomatik ve ücretsiz olarak eklenir.',
		db => 'minSepetAdet',
		customType=>'number',
		unlist => true,
		stil => 'normaltext',
		unlist => true,
		intab => 'diger',
	),
	array(
		isim => 'Sepet Asgari Tutar',
		defaultValue => '0',
		info => '0 = Sınır Yok. 40 = Sepette en az 40 TL lik ürün olması gerekir.<br />Eğer bir ürüne hem "Sepet Asgari Tutar", hem "Sepet Asgari Adet" hem de "Promosyon Ürünü" tanımlaması yapılırsa, o sipariş toplamı sonrasında ürün sepet otomatik ve ücretsiz olarak eklenir.',
		db => 'minSepet',
		customType=>'number',
		unlist => true,
		stil => 'normaltext',
		unlist => true,
		intab => 'diger',
	),
	array(
		isim => 'Promosyon Ürünü',
		db => 'promosyon',
		intab => 'diger',
		info => 'İşaretlenen ürünlerinden sepette 1 adet bulunabilir.<br />Eğer bir ürüne hem "Sepet Asgari Tutar", hem "Sepet Asgari Adet" hem de "Promosyon Ürünü" tanımlaması yapılırsa, o sipariş toplamı sonrasında ürün sepet otomatik ve *** ücretsiz *** olarak eklenir. ',
		unlist => true,
		stil => 'checkbox',
		width => 50,
		gerekli => '0'
	),
	array(
		isim => 'Tek Sipariş Min Adet<br>(0 = Sınır Yok.)',
		db => 'minSiparis',
		stil => 'normaltext',
		intab => 'stok',
		unlist => true
	),
	array(
		isim => 'Tek Sipariş Max Adet<br>(0 = Sınır Yok.)',
		db => 'maxSatis',
		stil => 'normaltext',
		customType=>'number',
		intab => 'stok',
		unlist => true
	),
	array(
		isim => 'Sipariş Stok Çarpanı',
		db => 'carpan',
		stil => 'normaltext',
		intab => 'stok',
		info=>'Hiç girilmezse ürün 1 ve katları sipariş verilebilir. 5 girilirse ürün 5 ve katları sipariş gerebilir.',
		unlist => true
	),
	array(
		isim => 'Piyasa Fiyatı',
		db => 'piyasafiyat',
		stil => 'normaltext',
		intab => 'genel,fiyatlar',
		multilang => true,
		unlist => true
	),
	array(
		isim => 'Alış Fiyatı (Bilgi Amaçlıdır)',
		db => 'bayifiyat',
		unlist => true,
		intab => 'fiyatlar',
		stil => 'normaltext'
	),
	array(
		isim => 'Fiyat',
		db => 'fiyat',
		align => 'right',
		width => 50,
		multilang => true,
		intab => 'genel,fiyatlar',
		info=>'Tüm fiyatlar KDV dahil girilmedilir. Fiyat girişlerinde virgül kullanılmamaldır.',
		stil => 'normaltext'
	),
	array(
		isim => 'Bayi Satış Fiyatı #1',
		db => 'fiyat1',
		align => 'right',
		intab => 'fiyatlar',
		unlist => true,
		info=>'Tüm fiyatlar KDV dahil girilmedilir. Fiyat girişlerinde virgül kullanılmamaldır.',
		stil => 'normaltext'
	),
	array(
		isim => 'Bayi Satış Fiyatı #2',
		db => 'fiyat2',
		align => 'right',
		unlist => true,
		intab => 'fiyatlar',
		info=>'Tüm fiyatlar KDV dahil girilmedilir. Fiyat girişlerinde virgül kullanılmamaldır.',
		stil => 'normaltext'
	),
	array(
		isim => 'Bayi Satış Fiyatı #3',
		db => 'fiyat3',
		align => 'right',
		unlist => true,
		intab => 'fiyatlar',
		info=>'Tüm fiyatlar KDV dahil girilmedilir. Fiyat girişlerinde virgül kullanılmamaldır.',
		stil => 'normaltext'
	),
	array(
		isim => 'Bayi Satış Fiyatı #4',
		db => 'fiyat4',
		align => 'right',
		unlist => true,
		intab => 'fiyatlar',
		info=>'Tüm fiyatlar KDV dahil girilmedilir. Fiyat girişlerinde virgül kullanılmamaldır.',
		stil => 'normaltext'
	),
	array(
		isim => 'Bayi Satış Fiyatı #5',
		db => 'fiyat5',
		align => 'right',
		unlist => true,
		intab => 'fiyatlar',
		info=>'Tüm fiyatlar KDV dahil girilmedilir. Fiyat girişlerinde virgül kullanılmamaldır.',
		stil => 'normaltext'
	),
	array(
		isim => 'Havale Orani',
		db => 'fiyath',
		unlist => true,
		intab => 'fiyatlar',
		info=>'Girilirse bu oran geçerli olur. Girilmezse, banka yönetiminde bulunan havale girişindeki indirim oranı geçerli olur.',
		stil => 'normaltext'
	),
	array(
		isim => 'İndirim Oranı',
		db => 'kar',
		align => 'right',
		unlist => true,
		intab => 'fiyatlar',
		stil => 'normaltext'
	),
	/*
	array(
		isim => 'Dosya URL Adresi',
		db => 'download',
		unlist => true,
		intab => 'diger',
		info=>'Eğer ürüne download edilebilecek bir dosya eklenmek isterseniz, URL adresini buraya girin. Kullanıcı, bu adresi <strong>sipariş onaylandığı ve iptal edilmediği</strong> sürece <a target="_blank" href="'.slink('shows').'">önceki siparişlerim</a> panelinden görüntüleyebilir.',
		stil => 'normaltext'
	),
	*/
	array(
		isim => 'X,Y Adet Ücretsiz Kampanya<br />Ör : 5,2 = 5 adet alana 2 adeti ücretsiz.',
		db => 'adetucretsiz',
		align => 'right',
		unlist => true,
		intab => 'diger',
		stil => 'normaltext'
	),
	array(
		isim => 'Peşin Fiyatına Taksit Kampanya<br />Ör : 5 = Ürün peşin fiyatına 5 taksit.',
		db => 'pesintaksit',
		align => 'right',
		info => '- Kullanıcının bu kampanyadan yararlanabilmesi için sepette kampanya dışında bir ürün bulunmamalıdır. <br />- Bu mod ödeme sayfasından taksit seçilebilen ödeme modülleri için geçerlidir.',
		unlist => true,
		customType=>'number',
		intab => 'diger',
		stil => 'normaltext'
	),
	array(
		isim => 'Kur',
		db => 'fiyatBirim',
		zorunlu => 1,
		defaultValue => 'TL',
		multilang => true,
		width => 40,
		intab => 'genel,fiyatlar',
		stil => 'dbpulldown',
		dbpulldown_data => array(
			db => 'fiyatbirim',
			base => 'code',
			name => 'code',
		)
	),

	array(
		isim => 'Kur - Bayi',
		db => 'fiyatBirimBayi',
		defaultValue => 'TL',
		multilang => true,
		unlist => true,
		width => 40,
		intab => 'genel,fiyatlar',
		info => 'Sadece Bayi Satış Fiyatı 1...5 arası girilen fiyatlarda ve ilgili bayi girişlerinde geçerli olur.',
		stil => 'dbpulldown',
		dbpulldown_data => array(
			db => 'fiyatbirim',
			base => 'code',
			name => 'code',
		)
	),

	array(
		isim => 'KDV',
		db => 'kdv',
		intab => 'genel,fiyatlar',
		stil => 'normaltext',
		defaultValue => '0.20',
		info=>'%20 için 0.2<br />%10 için 0.1<br />%1 için 0.01 girilmelidir.',
		width=>50,
		//unlist => true,

	),
	/*
				
	array(isim=>'KDV Tutar (opsyionel)',
			db=>'kdvtutar',
			stil=>'normaltext',
			defaultValue=>'0.20',
			unlist=>true),
	array(
		isim => 'Paraşüt ID',
		db => 'parasutID',
		unlist => !(file_exists('../cron/cron-parasut.php')),
		stil => 'normaltext',
		width => 100,
		intab => 'pazaryeri'
	),
	 */
	array(
		isim => 'Video Kodu',
		db => 'video',
		unlist => true,
		intab => 'gorsel',
		stil => 'textarea',
		rows => '5',
		cols => '40'
	),

	array(
		isim => 'Garanti Süresi',
		db => 'garanti',
		stil => 'normaltext',
		intab => 'diger',
		customType=>'number',
		defaultValue => '24',
		unlist => true
	),
	array(
		isim => 'Stok',
		db => 'stok',
		stil => 'normaltext',
		customType=>'number',
		width => 50,
		intab => 'genel,stok,varyant',
		info => 'Sepette sipariş aşamasında bekleyen stok adedi : <b>' . (int) hq("select sum(adet) from sepet where urunID='" . $_GET['ID'] . "' AND durum = 0") . '</b>. <br/><a href="s.php?f=sepet.php&urunID=' . $_GET['ID'] . '&durum=0" target="_blank">Stok Log Penceresi</a>.',
		align => 'center',
		gerekli => '0'
	),
	array(
		isim => 'Pazaryeri Stok Koruma',
		db => 'stokp',
		stil => 'normaltext',
		customType=>'number',
		unlist => true,
		intab => 'pazaryeri',
		info => 'Burada 3 girersek ve üründe 10 stok varsa, pazaryerlerinde 7 olarak güncellenir.',
		gerekli => '0'
	),

	array(
		isim => 'Stok Yedek',
		db => 'stoky',
		stil => 'normaltext',
		width => 30,
		unlist=>true,
		customType=>'number',
		intab => 'stok,varyant',
		info => 'Buranın yazılım sepet işleyişinde bir fonksiyonu yoktur. Girilen değer XML entegrasyonda, gelen stok sayısına eklenir. ',
		align => 'center',
		gerekli => '0'
	),

	array(
		isim => 'Fix Kargo Ücreti',
		db => 'fixKargoFiyat',
		stil => 'normaltext',
		unlist => true,
		intab => 'kargo',
		gerekli => '0'
	),
	array(
		isim => 'Kargo Desi Değeri',
		db => 'desi',
		stil => 'normaltext',
		intab => 'kargo',
		unlist => true,
		gerekli => '0'
	),
	array(
		isim => 'Kargo Teslimat Süresi (Gün)',
		db => 'kargoGun',
		stil => 'normaltext',
		customType=>'number',
		intab => 'kargo',
		unlist => true,
		gerekli => '0'
	),
	/*
	array(
		isim => 'Ürün Yurt dışından Gönderilir',
		db => 'ydisi',
		intab => 'vitrin,kargo',
		stil => 'checkbox',
		unlist => true,
		gerekli => '0'
	),
	*/
	array(
		isim => 'Öncelik',
		disableFilter => true,
		db => 'seq',
		width => 50,
		customType=>'number',
		intab => 'genel',
		stil => 'normaltext',
		gerekli => '0'
	),
	/*
				array(isim=>'PC Toplama Uyumlulukları',
					  db=>'PCToplama',
					  stil=>'checkboxlist',
					  unlist=>true,
					  checkboxlist_data =>array(db=>'pcToplama',
					  						  base=>'ID',
											  name=>'name',
											  ),
					  gerekli=>'0'),
	 */
	/*
	array(
		isim => 'Çiçeksepeti Zorunlu Özellikler',
		db => 'cicekozellik',
		info => 'Varyantı olmayan ürünlerde, her satıra başlık ve özellik : ile ayrılarak girilmelidir.<br />Örnek :<br />Renk:Siyah<br />Beden:Standart Boy',
		unlist => true,
		stil => 'textarea',
		rows => '4',
		cols => '64',
		intab => 'pazaryeri'
	),
	array(
		isim => 'Çiçek Sipariş Modu Aktif',
		db => 'cicek',
		intab => 'diger',
		info => 'İşaretlendiğinde ürün detayında, şehir, semt, tarih ve saat seçimi eklenir.',
		stil => 'checkbox',
		unlist => true,
		gerekli => '0'
	),
	*/
	array(
		isim => 'Kasa Önü Fırsatlarında Göster',
		db => 'kasa',
		intab => 'vitrin',
		unlist => true,
		stil => 'checkbox',
		width => 50,
		gerekli => '0'
	),
	array(
		isim => 'Bu Numune Üründür<br />(Ödeme sonrasında bu ürün ücreti,<br />promosyon kodu olarak gönderilir.)',
		db => 'numune',
		intab => 'diger',
		unlist => true,
		stil => 'checkbox',
		width => 50,
		gerekli => '0'
	),
	array(
		isim => 'Alternatif Gönderim Formu Göster',
		db => 'alter',
		intab => 'diger',
		stil => 'checkbox',
		unlist => true,
		width => 50,
		gerekli => '0'
	),
	array(
		isim => 'Anasayfada Listele',
		db => 'anasayfa',
		intab => 'vitrin',
		stil => 'checkbox',
		width => 40,
		gerekli => '0'
	),
	array(
		isim => 'Yerli Üretim',
		db => 'yerli',
		intab => 'vitrin',
		stil => 'checkbox',
		unlist => true,
		width => 40,
		gerekli => '0'
	),
	array(
		isim => 'İndirimde',
		db => 'indirimde',
		intab => 'vitrin',
		stil => 'checkbox',
		width => 40,
		gerekli => '0'
	),
	array(
		isim => 'Anında Kargo',
		db => 'anindaGonderim',
		stil => 'checkbox',
		intab => 'kargo,vitrin',
		width => 40,
		gerekli => '0'
	),
	array(
		isim => 'Ücretsiz Kargo',
		db => 'ucretsizKargo',
		stil => 'checkbox',
		intab => 'kargo,vitrin',
		width => 40,
		gerekli => '0'
	),
	array(
		isim => 'Ücretsiz Kapıda Ödeme',
		db => 'ucretsizKapida',
		stil => 'checkbox',
		intab => 'kargo,vitrin',
		width => 40,
		gerekli => '0'
	),
	array(
		isim => 'Yeni Ürün',
		db => 'yeni',
		intab => 'vitrin',
		width => 40,
		stil => 'checkbox',
		gerekli => '0'
	),
	/*
	array(
		isim => 'Şablon Liste 1',
		db => 'sablon1',
		intab => 'vitrin',
		stil => 'checkbox',
		info => 'Şablon desteği gerekir.',
		width => 50,
		unlist => true,
		gerekli => '0'
	),
	array(
		isim => 'Şablon Liste 2',
		db => 'sablon2',
		intab => 'vitrin',
		stil => 'checkbox',
		info => 'Şablon desteği gerekir.',
		width => 50,
		unlist => true,
		gerekli => '0'
	),
	array(
		isim => 'Şablon Liste 3',
		db => 'sablon3',
		intab => 'vitrin',
		stil => 'checkbox',
		info => 'Şablon desteği gerekir.',
		width => 50,
		unlist => true,
		gerekli => '0'
	),
	*/
	array(
		isim => 'Toplu İndirim veya Bayi İndirimi Uygulama',
		db => 'indirimyok',
		stil => 'checkbox',
		intab => 'fiyatlar',
		info=>'İşaretlendiğinde, bu ürün toplu indirim veya bayi gruplarına tanımlı indirimlerin dışında tutulur.',
		unlist => true,
		gerekli => '0'
	),
	array(
		isim => 'XML / API Servislerinde Gönderim Yapma',
		db => 'noxml',
		intab => 'pazaryeri',
		stil => 'checkbox',
		info=>'İşaretlendiğinde, bu ürün tüm XML çıktılarında ve Pazaryeri gibi API servislerinde gönderimi yapılmaz.',
		unlist => true,
		gerekli => '0'
	),

	array(
		isim => 'XML / API Servislerinde Güncelleme Yapma',
		db => 'noxmlup',
		intab => 'pazaryeri',
		stil => 'checkbox',
		info=>'İşaretlendiğinde, bu ürün tüm XML güncellemesi sırasında etiklenmez.',
		unlist => true,
		gerekli => '0'
	),

	 

	array(
		isim => 'N11 Servislerinde Gönderim Yapma',
		db => 'non11',
		intab => 'pazaryeri',
		stil => 'checkbox',
		info=>'İşaretlendiğinde, bu ürün N11 e gönderilmez ve güncellenmez.',
		unlist => true,
		gerekli => '0'
	),

	array(
		isim => 'Trendyol Servislerinde Gönderim Yapma',
		db => 'noty',
		intab => 'pazaryeri',
		stil => 'checkbox',
		info=>'İşaretlendiğinde, bu ürün Trendyol a gönderilmez ve güncellenmez.',
		unlist => true,
		gerekli => '0'
	),
	array(
		isim => 'Çiçeksepeti Servislerinde Gönderim Yapma',
		db => 'nocs',
		intab => 'pazaryeri',
		stil => 'checkbox',
		info=>'İşaretlendiğinde, bu ürün Çiçeksepeti ne gönderilmez ve güncellenmez.',
		unlist => true,
		gerekli => '0'
	),

	array(
		isim => 'Pazarama Servislerinde Gönderim Yapma',
		db => 'nopzr',
		intab => 'pazaryeri',
		stil => 'checkbox',
		unlist => true,
		gerekli => '0'
	),

	array(
		isim => 'HepsiBurada Servislerinde Gönderim Yapma',
		db => 'nohb',
		intab => 'pazaryeri',
		info=>'İşaretlendiğinde, bu ürün HepsiBurada ya gönderilmez ve güncellenmez.',
		stil => 'checkbox',
		unlist => true,
		gerekli => '0'
	),
	array(
		isim => 'Akakçe Servislerinde Gönderim Yapma',
		db => 'noak',
		intab => 'pazaryeri',
		info=>'İşaretlendiğinde, bu ürün Akakçe ye gönderilmez ve güncellenmez.',
		stil => 'checkbox',
		unlist => true,
		gerekli => '0'
	),
	array(
		isim => 'Allesgo Servislerinde Gönderim Yapma',
		db => 'noag',
		intab => 'pazaryeri',
		info=>'İşaretlendiğinde, bu ürün Allesgo ya gönderilmez ve güncellenmez.',
		stil => 'checkbox',
		unlist => true,
		gerekli => '0'
	),
	array(
		isim => 'Cimri Servislerinde Gönderim Yapma',
		db => 'nocimri',
		intab => 'pazaryeri',
		info=>'İşaretlendiğinde, bu ürün N11 e gönderilmez ve güncellenmez.',
		stil => 'checkbox',
		unlist => true,
		gerekli => '0'
	),

	array(
		isim => 'Google Merchant Servislerinde Gönderim Yapma',
		db => 'gnoxml',
		intab => 'pazaryeri',
		info=>'İşaretlendiğinde, bu ürün Google Merchant a gönderilmez ve güncellenmez.',
		stil => 'checkbox',
		unlist => true,
		gerekli => '0'
	),
	/*
	array(
		isim => 'Sadece Seri Olarak Eklenebilir',
		db => 'seri',
		intab => 'stok',
		stil => 'checkbox',
		info=>'İşaretlenirse ürün her varyasyonundan birer adet seri olarak eklenir. Amaç seri satışını zorunlu kılmaktır. Sepete eklenen ürün varyasyonu tek başına silinemez. Silindiğinden, sepetten ürüne ait tüm varyasyonlar çıkarılır. ',
		unlist => true,
		gerekli => '0'
	),
	*/
	array(
		isim => 'Ön Sipariş Verilebilir',
		db => 'onsiparis',
		intab => 'stok',
		info => 'İşaretlendiğinde, eğer ürün stokta kalmamışsa, sepete eklenebilir. Sepete eklenmeden önce kullanıcı, -Ön Sipariş Bilgi- kısmına girilen veri ile bilgilendirilir.',
		stil => 'checkbox',
		unlist => true,
		gerekli => '0'
	),
	array(
		isim => 'Ön Sipariş Bilgi',
		db => 'onsiparisinfo',
		intab => 'stok',
		multilang => true,
		stil => 'normaltext',
		unlist => true,
		gerekli => '0'
	),
	array(
		isim => 'Fiyat Sorunuz Olarak Gelsin',
		db => 'sigorta',
		intab => 'fiyatlar',
		stil => 'checkbox',
		info => 'İşaretlendiğinde, ürün sepete atılamaz. Fiyata tıklandığında kullanıcı iletişim sayfasına yönlendirilir. İletişim sayfasında başlık otomatik dolar.',
		unlist => true,
		gerekli => '0'
	),
	array(
		isim => 'Sadece Bu Bayi Grupları Görebilir',
		db => 'userGroup',
		intab => 'diger',
		stil => 'multiplechoice',
		unlist => true,
		info => 'Seçildiğinde bu ürün sadece bu kullanıcı grupları tarafından listelenebilir. Seçim olmazsa herkes tarafından görüntülenebilir.',
		multiplechoice_data => array(
			db => 'userGroups',
			base => 'ID',
			name => 'name',
		),
		intabKey => 'userGroup[]',
		intab => 'diger',
		gerekli => '0'
	),
	array(
		isim => 'Giriş Tarihi',
		db => 'tarih',
		intab => 'diger',
		stil => 'date',
		unlist => true,
		defaultValue => date('Y-m-d'),
		'readonly' => true,
		gerekli => '0'
	),
	array(
		isim => 'Aktif',
		db => 'active',
		intab => 'genel',
		stil => 'checkbox',
		width => 50,
		gerekli => '0'
	),
	array(
		isim => 'Pazaryeri',
		db => 'showCatIDs',
        'readonly' => true,
		stil => 'pazaryeri',
		noedit=>true,
		width => 192
	),
	array(
		isim => '<img id="google-label" src="images/google.png" />',
		offline => true,
		unlist => true,
		stil => 'customtext',
		intab => 'seo',
		text => '<div name="seo" id="seopreview-google"></div>'
	),

);

//if($_GET['ID'])
{
	$varUrunIcerik =
		array(
			isim => 'Ürün Varyasyonları',
			offline => true,
			unlist => true,
			stil => 'customtext',
			intabKey => 'varyasyon-gosterim',
			info => '<ul>'.(!hq("select ID from var limit 0,1") ? '<li><span class="color-red">Seçim yapabilmek için önce <a href="s.php?f=varyasyon.php" target="_blank">Ürün Varyasyonları</a> panelinden, varyasyonları tanımlamalısınız.</span></li>' : '').'<li><span class="color-red">*** Varyasyon altyapısı gereği iki varyant isimi aynı olmamalıdır. ***</span></li><li>Varyasyon limiti sayısını, <a href="s.php?f=siteAyarlari.php">"Genel Ayarlar"</a> panelinden kişiselleştirebiliriniz.</li></ul>',
			intab => 'varyant',
			text => v5Admin::urunVarList((int) $_GET['ID'])
		);
	array_unshift($icerik, $varUrunIcerik);
}

if (hq("select ID from langs limit 0,1")) 
{
	$langIcerik = array(
		array(
			isim => 'Bu Dillerde Gizle',
			db => 'hidelangs',
			intabKey => 'hidelangs[]',
			intab => 'diger',
			stil => 'multiplechoice',
			unlist => true,
			multiplechoice_data => array(
				db => 'langs',
				base => 'code',
				name => 'name',
			),
			gerekli => '0'
		),
	);
	$icerik = array_merge($langIcerik,$icerik);
}
// if ($siteTipi == 'TEKURUN' || $siteTipi == 'GRUPSATIS')
{
	$tekUrunIcerik = array(
		array(
			isim => 'Sayaç Başlangıç Tarihi',
			db => 'start',
			intab => 'diger',
			info => 'Aktif olabilmesi için, şablon desteği gerekir.',
			stil => 'date',
			unlist => true,
			setTime => true,
			gerekli => '0'
		),
		array(
			isim => 'Sayaç Bitiş Tarihi',
			db => 'finish',
			stil => 'date',
			intab => 'diger',
			info => 'Aktif olabilmesi için, şablon desteği gerekir.',
			unlist => true,
			setTime => true,
			gerekli => '0'
		),
	);
	$icerik = array_merge($icerik, $tekUrunIcerik);
}
/*
if ($siteTipi == 'GRUPSATIS') {
	$grupIcerik = array(
		array(
			isim => 'Fırsatın Gerçekleşeceği İl',
			db => 'data4',
			intab => 'genel',
			unlist => true,
			stil => 'dbpulldown',
			dbpulldown_data => array(
				db => 'iller',
				base => 'plakaID',
				name => 'name',
			)
		),
		array(
			isim => 'Fırsata Adres Bilgileri',
			disableFilter => true,
			db => 'data3',
			stil => 'HTML',
			intab => 'genel',
			en => '450',
			boy => '150',
			//multilang => true,
			intab => 'genel',
			gerekli => '1'
		),
		array(
			isim => 'Fırsata Ait Detaylar (Liste)',
			disableFilter => true,
			db => 'data2',
			multilang => true,
			stil => 'HTML',
			en => '450',
			boy => '150',
			unlist => true,
			intab => 'genel',
			gerekli => '1'
		),
		array(
			isim => 'Öne Çıkanlar (Liste)',
			disableFilter => true,
			db => 'data1',
			multilang => true,
			stil => 'HTML',
			en => '450',
			boy => '150',
			unlist => true,
			intab => 'genel',
			gerekli => '1'
		),
		array(
			isim => 'Grup Satışı İçin Minimum Satış Adeti',
			disableFilter => true,
			db => 'minSatis',
			stil => 'normaltext',
			unlist => true,
			intab => 'genel',
			gerekli => '1'
		),
	
		array(isim=>'Kod Doğrulaması Yapabilecek Kullanıcı',
					  db=>'userID',
					  stil=>'dbpulldown',
					  width=>182,
					  unlist=>true,
					  dbpulldown_data =>array(db=>'user',
					  						  base=>'ID',
											  name=>'username',
											  ),
					  detailLink=>'s.php?f=users.php&y=d&ID={%%}',
					  detailText=>'Kullanıcı Detayları'),
	 

	);
	$icerik = array_merge($icerik, $grupIcerik);
}
*/
$urunFieldArray = array();
$q = my_mysql_query("select * from urunField where fname !='' AND ftype != '' AND name != '' order by seq");
while ($d = my_mysql_fetch_array($q)) {
	$urunFieldArray[] = array(
		isim => addslashes($d['name']),
		disableFilter => true,
		db => $d['fname'],
		stil => $d['ftype'],
		unlist => true,
		intab => 'ekfield',
		gerekli => '1'
	);
}

$icerik = array_merge($icerik, $urunFieldArray);

/*
if (file_exists('mod_CustomBot_<firma>.php')) {
	require_once('mod_CustomBot_<firma>.php');
	$icerik = array_merge(SpCustomBot_<firma>::getAdminUrunArray(), $icerik);
}
 */

if (file_exists('../include/mod_HepsiBurada.php')) {

	$pazarArraySet = array(
		array(
			isim => 'HepsiBurada Fiyat Ekle',
			db => 'hb_e',
			unlist => true,
			stil => 'normaltext',
			intab => 'pazaryeri',
			info=>'Girilen tutar, gönderilecen tutara artı olarak eklenir.',
			gerekli => '0'
		),
		array(
			isim => 'Ürün HepsiBurada Kodu',
			info => 'Ürün ShopPHP tarafından yüklendiğinde doldurulmasına gerek yoktur. Ürün manuel veya farklı bir app ile HepsiBurada paneline yüklendiyse, eşleşmesi için buraya HepsiBurada ürün kodu girilebilir.',
			unlist => true,
			db => 'barkodNo_HB',
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		),
		array(
			isim => 'HepsiBurada Güncelleme Bekliyor',
			db => 'hbup',
			intab => 'pazaryeri',
			unlist => true,
			stil => 'checkbox',
			width => 29,
			gerekli => '0'
		),
	);
	$icerik = array_merge($icerik,$pazarArraySet);
}

if (file_exists('../include/mod_Ciceksepeti.php')) {

	$pazarArraySet = array(
		array(
			isim => 'ÇiçekSepeti Fiyat Ekle',
			db => 'cs_e',
			unlist => true,
			stil => 'normaltext',
			intab => 'pazaryeri',
			info=>'Girilen tutar, gönderilecen tutara artı olarak eklenir.',
			gerekli => '0'
		),
		array(
			isim => 'Ürün ÇiçekSepeti Kodu',
			info => 'Ürün ShopPHP tarafından yüklendiğinde doldurulmasına gerek yoktur. Ürün manuel veya farklı bir app ile ÇiçekSepeti paneline yüklendiyse, eşleşmesi için buraya ÇiçekSepeti ürün kodu girilebilir.',
			unlist => true,
			db => 'barkodNo_CS',
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		),
		array(
			isim => 'ÇiçekSepeti Güncelleme Bekliyor',
			db => 'csup',
			intab => 'pazaryeri',
			unlist => true,
			stil => 'checkbox',
			width => 29,
			gerekli => '0'
		),
	);
	$icerik = array_merge($icerik,$pazarArraySet);
}

if (file_exists('../include/mod_Allesgo.php')) {

	$pazarArraySet = array(
		array(
			isim => 'Allesgo Fiyat Ekle',
			db => 'ag_e',
			info=>'Girilen tutar, gönderilecen tutara artı olarak eklenir.',
			unlist => true,
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		),
		array(
			isim => 'Ürün Allesgo Kodu',
			info => 'Ürün ShopPHP tarafından yüklendiğinde doldurulmasına gerek yoktur. Ürün manuel veya farklı bir app ile Allesgo paneline yüklendiyse, eşleşmesi için buraya Allesgo ürün kodu girilebilir.',
			unlist => true,
			db => 'barkodNo_AG',
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		),
		array(
			isim => 'Alleso Güncelleme Bekliyor',
			db => 'agup',
			intab => 'pazaryeri',
			unlist => true,
			stil => 'checkbox',
			width => 29,
			gerekli => '0'
		),
	);
	$icerik = array_merge($icerik,$pazarArraySet);
}

if (file_exists('../include/mod_Pazarama.php')) {

	$pazarArraySet = array(
		array(
			isim => 'Pazarama Fiyat Ekle',
			db => 'pzr_e',
			unlist => true,
			info=>'Girilen tutar, gönderilecen tutara artı olarak eklenir.',
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		),
		array(
			isim => 'Pazarama Kodu',
			width => 40,
			unlist => true,
			db => 'barkodNo_pzr',
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		),

		array(
			isim => 'Pazarama Güncelleme Bekliyor',
			db => 'pzrup',
			intab => 'pazaryeri',
			unlist => true,
			stil => 'checkbox',
			width => 29,
			gerekli => '0'
		),

		array(
			isim => 'Pazarama Güncelleme Tarihi',
			unlist => true,
			db => 'pzr_tarih',
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		)
	);
	$icerik = array_merge($icerik,$pazarArraySet);
}


if (file_exists('../include/mod_Trendyol.php')) {

	$pazarArraySet = array(
		array(
			isim => 'Trendyol Fiyat Ekle',
			db => 'ty_e',
			unlist => true,
			info=>'Girilen tutar, gönderilecen tutara artı olarak eklenir.',
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		),
		array(
			isim => 'Trendyol Kargo Teslim Süresi',
			db => 'deliveryDuration',
			unlist => true,
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		),
		array(
			isim => 'TY Kodu',
			width => 40,
			unlist => true,
			db => 'barkodNo_ty',
			info => 'Bu kısım otomatik dolar. Eğer bu ürün zaten Trendyolda önceden kayıtlı değilse buraya bir veri girmeyin. Buraya -1 Girerseniz ürün ilgili pazaryerinde işleme konmaz.',
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		),

		array(
			isim => 'Trendyol Güncelleme Bekliyor',
			db => 'tyup',
			intab => 'pazaryeri',
			unlist => true,
			stil => 'checkbox',
			width => 29,
			gerekli => '0'
		),

		array(
			isim => 'Trendyol Güncelleme Tarihi',
			unlist => true,
			db => 'ty_tarih',
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		)
	);
	$icerik = array_merge($icerik,$pazarArraySet);
}

if (file_exists('../include/mod_N11.php')) {

	$pazarArraySet = array(
		array(
			isim => 'N11 Bundle Aktif',
			db => 'n11BundleActive',
			intab => 'pazaryeri',
			unlist => true,
			stil => 'checkbox',
			width => 29,
			gerekli => '0'
		),

		array(
			isim => 'N11 Katalog Kodu Kodu',
			info => 'Ürünün N11 katalog numarası\'dır. N11\'de tek bir ilan üzerinde birden fazla satıcının toplandığı gtinsiz ürünlerin katalogtan çekilerek kullanımı sağlanır. <br/><br />N11 katalog ID sine ise; N11 panetlindeki ürün yönetimi-yeni ürün ekle-katagori seçimi-Barkod / GTIN(N11 Kataloğundan Al diyerek)-Barkod / GTIN Arama alanını Ürün Adı veya Barkod / GTIN aratıp, Arama Sonuç Listesi\'nde N11 Katalog ID kolonu altından ulaşabilirsiniz. ',
			unlist => true,
			db => 'n11CatalogId',
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		),

		array(
			isim => 'N11 Fiyat Ekle',
			db => 'n11_e',
			unlist => true,
			info=>'Girilen tutar, gönderilecen tutara artı olarak eklenir.',
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		),

		array(
			isim => 'N11 Kodu',
			unlist => true,
			width => 40,
			info => 'Bu kısım otomatik dolar. Eğer bu ürün zaten N11 de önceden kayıtlı değilse buraya bir veri girmeyin.',
			db => 'barkodNo_n11',
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		),

		array(
			isim => 'N11 Alışveriş Şablonu',
			unlist => true,
			info => 'Girilmezse N11 ayarlarında girilen değer geçerli olur.',
			db => 'n11_sablon',
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		),
		array(
			isim => 'N11 Güncelleme Bekliyor',
			db => 'n11up',
			intab => 'pazaryeri',
			unlist => true,
			stil => 'checkbox',
			width => 29,
			gerekli => '0'
		),
		array(
			isim => 'N11 Güncelleme Tarihi',
			unlist => true,
			db => 'n11_tarih',
			stil => 'normaltext',
			intab => 'pazaryeri',
			gerekli => '0'
		)
	);
	$icerik = array_merge($icerik,$pazarArraySet);
}

/*
if (file_exists('../include/mod_Amazon.php')) {
	require_once('../include/mod_Amazon.php');
	$icerik = array_merge(SpAmazon::getAdminArray(), $icerik);
	$tempInfo .= SpAmazon::getAdminJS();
}
*/
if (file_exists('../include/mod_Kiralama.php')) {
	require_once('../include/mod_Kiralama.php');
	$icerik = array_merge(SpKiralama::getAdminArray(), $icerik);
	$adminTabs[50] = array('kiralama', 'fa-users', 'Kiralama');
}

/*
if (file_exists('../include/mod_Hali.php')) {
	require_once('../include/mod_Hali.php');
	if(class_exists('SpHali'))
		$icerik = array_merge(SpHali::getAdminArray(), $icerik);
	$adminTabs[51] = array('olcu','fa-users','Ölçü');
}
*/
if (file_exists('../include/mod_Altin.php')) {
//	require_once('../include/mod_Altin.php');
	if (class_exists('SpAltin'))
		$icerik = array_merge(SpAltin::getAdminArray(), $icerik);
	$adminTabs[52] = array('altin', 'fa-users', 'Altın');
}

if (file_exists('../include/mod_Abonelik.php')) {
	require_once('../include/mod_Abonelik.php');
	$icerik = array_merge(SpAbonelik::getAdminArray(), $icerik);
	$adminTabs[53] = array('abonelik', 'fa-users', 'Abonelik');
}
require_once('../include/mod_Paketler.php');

if ($_GET['y'] == 'd' || $_GET['y'] == 'e') {

	$adminTabs[0] = array('genel', 'fa-shopping-cart', 'Genel Bilgiler');
	$adminTabs[1] = array('gorsel', 'fa-picture-o', 'Görseller');
	$adminTabs[2] = array('fiyatlar', 'fa-try', 'Fiyatlar');
	$adminTabs[3] = array('stok', 'fa-qrcode', 'Stok');
	$adminTabs[4] = array('seo', 'fa-search', 'SEO');
	$adminTabs[5] = array('vitrin', 'fa-eye fa-check-square', 'Vitrin');
	$adminTabs[6] = array('varyant', 'fa-random', 'Varyant');
	$adminTabs[7] = array('kargo', 'fa-truck', 'Kargo');
	$adminTabs[9] = array('pazaryeri', 'fa-cubes', 'XML / API');
	$adminTabs[100] = array('diger', 'fa-puzzle-piece', 'Diğer');
	$adminTabs[101] = array('ekfield', 'fa-puzzle-piece', 'Ek Fieldlar');

	ksort($adminTabs);


	if ($_GET['ID'] && !$_POST['name']) {
		$pazarLog = hq("select group_concat('Pazaryeri : ',site,'\n-------------------------------------\n',log separator '\n\n') from pazaryeri where urunID='".$_GET['ID']."'");
		$url = '//' . $_SERVER["SERVER_NAME"] . urunlink((int) $_GET['ID']);
		$tempInfo .= adminInfov5('Düzenleme yapılan ürünün URL adresi :<br /> <a href="' . $url . '" target="_blank">https:' . $url . '</a>','cube');
		$tempInfo .= adminInfov5('Bu ürün bugüne kadar toplam <strong>' . (int) hq("select sum(adet) from sepet where urunID='" . $_GET['ID'] . "' AND durum > 0 AND durum < 90") . '</strong> adet satın alındı.<br />- Sepet bazında satışları için <a target="_blank" href="s.php?f=sepet.php&urunID=' . $_GET['ID'] . '">tıklayın</a>.<br />- Kullanıcı bazında satışları için <a target="_blank" href="s.php?f=sepetToplam.php&urunID=' . $_GET['ID'] . '&group=user">tıklayın</a>.'.(1==1?'<br />- Pazaryeri gönderimi log kayıtları için <a href="" onclick="$(\'#pazarLog\').toggle(); return false;">tıklayın</a>.<div id="pazarLog" style="display:none;"><textarea style="width:100%; height:200px; background-color:#000; color:#fff; padding:10px; margin-top:10px;">'.strip_tags($pazarLog).'</textarea> </div>':''),'money');
		
		$tempInfo .= adminInfov5('<a target="_blank" href="s.php?f=pn.php&y=e&urunID=' . $_GET['ID'] . '">Ürünü push notification ile göndermek için tıklayın.</a>','mobile');
		
		my_mysql_query("update urun set sold = '".(int) hq("select sum(adet) from sepet where urunID='" . $_GET['ID'] . "' AND durum > 0 AND durum < 90")."' where ID='".$_GET['ID']."'");
	}
}
else
{
	$tempInfo .= adminInfov5('Ürünün ID numarasına sağ tıklayarak, ürün düzenlemesini yeni pencerede açabilirsiniz.','cube');

}
$_POST['prefix'] = md5($_POST['start']);
$KDVHaricFiyat = $_POST['fiyatkdvharic'];
unset($_POST['fiyatkdvharic']);
$oncekiFiyat = hq("select fiyat from urun where ID='" . $_POST['ID'] . "'");
$oncekiStok = hq("select stok from urun where ID='" . $_POST['ID'] . "'");
if ($KDVHaricFiyat && ($_POST['fiyat'] == $oncekiFiyat)) {
	$_POST['fiyat'] = $KDVHaricFiyat + ($KDVHaricFiyat * $_POST['kdv']);
	$_POST['fiyat'] = my_money_format('%i', $_POST['fiyat']);
	$_POST['fiyat'] = str_replace(",", "", $_POST['fiyat']);
}
if ($_POST['name'] && $_POST['ID']) {

	Sepet::urunFiltreGuncelle($_POST['ID']);
	fiyatAlarm($_POST['ID'], $_POST['fiyat'], $_POST['fiyatBirim']);
	stokAlarm($_POST['ID'], $_POST['stok']);
}
if ($_POST['ID'] && $_POST['name']) {
	cleanBasket($_POST['ID']);
}
if (!$_POST['fiyatBirim'])
	$_POST['fiyatBirim'] = 'TL';

if ($_POST['fiyat']) {
	if ($oncekiFiyat != $_POST['fiyat']) {
		cleanBasket($_POST['ID']);
	}
	$_POST['fiyat'] = (float)str_replace(',', '.', $_POST['fiyat']);
	if ($_POST['fiyat1'])
		$_POST['fiyat1'] = (float)str_replace(',', '.', $_POST['fiyat1']);
	if ($_POST['fiyat2'])
		$_POST['fiyat2'] = (float)str_replace(',', '.', $_POST['fiyat2']);
	if ($_POST['fiyat3'])
		$_POST['fiyat3'] = (float)str_replace(',', '.', $_POST['fiyat3']);
	if ($_POST['fiyat4'])
		$_POST['fiyat4'] = (float)str_replace(',', '.', $_POST['fiyat4']);
	if ($_POST['fiyat5'])
		$_POST['fiyat5'] = (float)str_replace(',', '.', $_POST['fiyat5']);
	if ($_POST['carpan'])
		$_POST['carpan'] = (float)str_replace(',', '.', $_POST['carpan']);
}

if ($_POST['name'] && !$_POST['stok'] && $oncekiStok) {
	cleanBasket($_POST['ID']);
}

setAdminPostSEOField();
if ($_POST['name'] && $_POST['ID'])
	adminLog($_POST, array('active', 'fiyat', 'fiyat1', 'fiyat2', 'fiyat3', 'fiyat4', 'fiyat5', 'fiyatBirim', 'piyasafiyat', 'stok'), $dbase, $_POST['ID']);

if (!$_GET['ID'] && $_GET['y'] != 'e') {
	$preBlock.= '<div id="urun-arama-container">' . v5Admin::fullBlock('<span class="cursor-pointer" onclick="$(\'#urun-arama-ac\').click()">Ürün Arama</span>

	<div class="form-check form-switch mb-2 float-right">
                        <input class="form-check-input" type="checkbox" id="urun-arama-ac" '.($_SESSION['cf_urun-arama-ac']?'checked="checked"':'').'>
                      </div>', v5Admin::urunAramaForm(),($_SESSION['cf_urun-arama-ac']?'':'mfp-hide ').'urun-arama') . '</div>';
	if ($_POST['urun-arama-post'])
		$preBlock.=  '<script type="text/javascript">$(\'#urun-arama-ac\').click();</script>';
}

$hizliJS = "
<script type='text/javascript'>
		function updateQSelectList(id,data)
		{
			var ofirst = $(id).find('option:first');
			if(!data)
			{
				return false;
				$(id).load('ajax.php?act=selectCatList');	
			}
			else
				$(id).html(data);	
			$(id).select2();
		}
</script>
";

$hizliKategoriForm = v5Admin::simpleModal('cat-dialog-form','Hızlı Kategori Ekleme','<select class="form-select no-select2" id="f-parentCatID"><option value="0">Üst Kategori</option></select><br /><br /><input type="text" placeholder="Kategori Adı" id="f-catName" class="form-control mb-md">','<button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Kapat</button><button onclick="katKaydet();" type="button" class="btn btn-primary">Kaydet</button>').'
	<script type="text/javascript">
		' . "
		function catDialogLoad()
		{
			$.get('ajax.php?act=selectCatList', function(data) 
			{
				var id = '#f-parentCatID';
				var ofirst = $(id).find('option:first');
				$(id).html(data);
				$(ofirst).prependTo(id);
				//$(id).select2('destroy');
				//$(id).select2();			
			});
		}

		function editCat()
		{
			var catID = $('[name=catID]').val();
			if(!catID)
				return;
			window.open('s.php?f=kategori.php&y=d&ID=' + catID);
		}
		
		function katKaydet()
		{
			if(!$('#f-catName').val()) {
				$('#cat-dialog-form').modal('hide');
				return;
			}
			$.get('ajax.php?act=catSave&name='+$('#f-catName').val()+'&parentCatID=' + $('#f-parentCatID').val(), function(data) 
			{
				$('#cat-dialog-form').modal('hide');
				updateQSelectList('select[name=catID]',data);							
			});
			
		}
		" . '
	</script>
';

$kategoriDegistirForm = v5Admin::simpleModal('cat-change-dialog-form','Toplu Kategori Değiştirme','<select class="form-select no-select2" id="f-catID"><option value="0">Kategori</option></select>','<button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Kapat</button><button onclick="katcKaydet();" type="button" class="btn btn-primary">Kaydet</button>').'
	<script type="text/javascript">
		' . "
		var moveCatString = '';
		function katcKaydet()
		{
			$.ajax({
				type: \"POST\",
				url: \"s.php?f=" . $_GET['f'] . $type . "&MoveCatID=\" + $('#f-catID').val(),
				data: moveCatString,
				success: function(msg){
					 $(\"#flex1\").flexReload();
					 $('#cat-change-dialog-form').modal('hide');	
				}
			  });
		}
		" . '
	</script>
';



$hizliMarkaForm = v5Admin::simpleModal('brand-dialog-form','Hızlı Marka Ekleme','<input type="text" placeholder="Marka Adı" autofocus id="f-brandName" class="form-control mb-md">','<button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Kapat</button><button onclick="markaKaydet();" type="button" class="btn btn-primary">Kaydet</button>').'
	<script type="text/javascript">
		' . "
		function editBrand()
		{
			var markaID = $('[name=markaID]').val();
			if(!markaID)
				return;
			window.open('s.php?f=marka.php&y=d&ID=' + markaID);
		}

		function markaKaydet()
		{
			if(!$('#f-brandName').val()) 
			{
				$('#brand-dialog-form').modal('hide');
				return;
			}
			$.get('ajax.php?act=brandSave&name='+$('#f-brandName').val(), function(data) 
			{
				$('#brand-dialog-form').modal('hide');
				updateQSelectList('select[name=markaID]',data);						
			});
			
		}
	</script>
";

$hizliVarForm = v5Admin::simpleModal('var-dialog-form','Hızlı Varyasyon Ekleme','<input type="text" placeholder="Varyasyon Adı" id="f-varName" class="form-control mb-md">','<button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Kapat</button><button onclick="varKaydet();" type="button" class="btn btn-primary">Kaydet</button>').'
	<script type="text/javascript">
		' . "
			
		var varVal = '';
		var varUrunID = '';
		var varSeq = '';
		function openVarDialog(val,urunID,seq)
		{
			varVal = val;
			varUrunID = urunID;
			varSeq = seq;
			$('#var-dialog-form').modal('show');
			return;
		}
		
		function varKaydet()
		{
			$.get('ajax.php?act=varSave&varID='+varVal+'&name='+$('#f-varName').val(), function(data) 
			{
				updateVarTable(varVal,varUrunID,varSeq);	
				$('#f-varName').val('').attr('placeholder','Varyasyon Eklendi. Yeni Varyasyon Girebilirsiniz.');		
			});
			
		}
		" . '
	</script>
';

$dir = dirname(__FILE__);
$files = glob($dir . '/modurun_*.php');
foreach($files as $file) {
    include_once($file);
}


if ($_GET['y'] == 'd') {
	$catID = hq("select catID from urun where ID='" . $_GET['ID'] . "'");
	$agCode = hq("select ag_Kod from kategori where ID='" . $catID . "'");
	if ($agCode)
	$tempInfo .= v5Admin::simpleButtonWithImage('s.php?f=kategori.php&y=d&ID=' . $catID . '&ag_upload=1&agcatID=' . $agCode . '&urunID=' . $_GET['ID'], '', 'layer', 'Allesgo\'ya Gönder', 'info');

	$tyCode = hq("select ty_Kod from kategori where ID='" . $catID . "'");
	if ($tyCode)
	$tempInfo .= v5Admin::simpleButtonWithImage('s.php?f=kategori.php&y=d&ID=' . $catID . '&ty_upload=1&tycatID=' . $tyCode . '&urunID=' . $_GET['ID'], '', 'layer', 'Trendyol\'a Gönder', 'success');
	$hbCode = hq("select hb_Kod from kategori where ID='" . $catID . "'");
	if ($hbCode)
	$tempInfo .= v5Admin::simpleButtonWithImage('s.php?f=kategori.php&y=d&ID=' . $catID . '&hb_upload=1&hbcatID=' . $hbCode . '&urunID=' . $_GET['ID'], '', 'layer', 'HepsiBurada\'ya Gönder', 'warning');
	$n11Code = hq("select yc_Kod from kategori where ID='" . $catID . "'");
	if ($n11Code)
	$tempInfo .= v5Admin::simpleButtonWithImage('s.php?f=kategori.php&y=d&ID=' . $catID . '&n11_upload=1&n11catID=' . $n11Code . '&urunID=' . $_GET['ID'], '', 'layer', 'N11\'e Gönder', 'danger');

	$csCode = hq("select cs_Kod from kategori where ID='" . $catID . "'");
	if ($csCode)
	$tempInfo .= v5Admin::simpleButtonWithImage('s.php?f=kategori.php&y=d&ID=' . $catID . '&cs_upload=1&cscatID=' . $csCode . '&urunID=' . $_GET['ID'], '', 'layer', 'ÇiçekSepeti\'ne Gönder', 'dark');

	$paCode = hq("select pzr_Kod from kategori where ID='" . $catID . "'");
	if ((string)$paCode != '')
		$tempInfo .= v5Admin::simpleButtonWithImage('s.php?f=kategori.php&y=d&ID=' . $catID . '&pzr_upload=1&pzrcatID=' . $paCode . '&urunID=' . $_GET['ID'], '', 'layer', 'Pazarama\'ya Gönder', 'dark');


	include_once('../include/mod_Social.php');
	if (function_exists('shareThisPage'))
	$tempInfo .= shareThisPage(urunLink($_GET['ID']), hq("select name from urun where ID='" . $_GET['ID'] . "'") . ' ' . fixFiyat(hq("select fiyat from urun where ID='" . $_GET['ID'] . "'"), 9999999, $_GET['ID']) . ' ' . hq("select fiyatBirim from urun where ID='" . $_GET['ID'] . "'"));
}

if (($_GET['y'] == 'd' || $_GET['y'] == 'e') && !$_POST['catID'])
	 $tempInfo .= v4Admin::generateTabMenu($adminTabs, $icerik, $dbase);

echo $hizliJS;
echo $hizliKategoriForm;
echo $hizliMarkaForm;
echo $hizliVarForm;
echo $kategoriDegistirForm;

$fArray = array('kdv','fiyat','fiyat1','fiyat2','fiyat3','fiyat4','fiyat5','bayifiyat','fiyath','kar');
foreach($fArray as $f)
{
	$_POST[$f] = str_replace(',','.',$_POST[$f]);
}

echo adminv3($dbase, $where, $icerik, $ozellikler);
//v4Admin::updateUrunStokVar($urunID);
if ($_POST['name']) {
	my_mysql_query("update urun set fiyatBirimBayi=fiyatBirim where fiyatBirimBayi=''");
	if (!$_POST['ID'])
		$urunID = hq("select ID from urun order by ID desc limit 0,1");
	else
		$urunID = $_POST['ID'];

	foreach ($pazarArray as $p) {
		my_mysql_query("update urun set $p = 1 where ID='$urunID'");
	}
	include('../include/lib-pazar.php');
	if(function_exists('urunUpdated'))
	{
		$urunUpdated = addslashes(urunUpdated($urunID));
		if($urunUpdated)
			echo "<script>$('.alert.alert-primary:first').html('<div class=\"d-block\">".$urunUpdated."</div>');</script>";
	}
	v4Admin::updateUrunStokVar($urunID);

	if ($_POST['var-cat-esitle']) {
		$q = my_mysql_query("select ID from urun where catID='" . $_POST['catID'] . "'");
		while ($d = my_mysql_fetch_array($q)) {
			v4Admin::updateUrunStokVar($d['ID']);
		}
	}

	if ($_POST['talep-esitle']) {
		my_mysql_query("update urun set talepText = '" . $_POST['talepText'] . "', talepSelect = '" . $_POST['talepSelect'] . "',talepDosya = '" . $_POST['talepDosya'] . "' where catID='" . $_POST['catID'] . "'");
	}

	updateUrunShowCatIDs($urunID);
	cleancache();
}

if($_POST['pakID'])
{
	if (!$_POST['ID'])
		$urunID = hq("select ID from urun order by ID desc limit 0,1");
	else
		$urunID = $_POST['ID'];
	urunPaketGuncelle($urunID);	
}
if ($_GET['y'] == 'dx') {
	echo "<script type='text/javascript'>$('#fiyatkdvharic').val(parseFloat($('#fiyat').val()) / (1 + parseFloat($('#kdv').val()))).toFixed(2).replace('.00','');</script>";
}
if ($_GET['y'] == 'd' || $_GET['y'] == 'e') {
	echo "<script type='text/javascript'>$('.panel').css('marginBottom','600px');</script>";
}
if(isset($_GET['ID']) && hq("select ID from urun where catID != '' AND markaID != '' AND ID='".$_GET['ID']."'"))
	echo googlePreview('urunID','urunDetay',(string)urunLink($_GET['ID']));
