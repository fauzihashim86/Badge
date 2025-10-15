<?php
include "security.php";
if(isset($_GET['id'])){
$id = $_GET['id'];
?>
<html xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns:dt="uuid:C2F41010-65B3-11d1-A29F-00AA00C14882" xmlns:m="http://schemas.microsoft.com/office/2004/12/omml" xmlns="http://www.w3.org/TR/REC-html40">
<head>
  <meta http-equiv=Content-Type content="text/html; charset=windows-1252">
  <meta name=ProgId content=Word.Document>
  <meta name=Generator content="Microsoft Word 15">
  <meta name=Originator content="Microsoft Word 15">
  <title><?php echo $id;?></title>
  <link rel="icon" href="src/images/<?php echo $sitelogo;?>" type="image/x-icon">
  <style>
  <!--
   /* Font Definitions */
   @font-face
  	{font-family:"Cambria Math";
  	panose-1:2 4 5 3 5 4 6 3 2 4;
  	mso-font-charset:0;
  	mso-generic-font-family:roman;
  	mso-font-pitch:variable;
  	mso-font-signature:-536870145 1107305727 0 0 415 0;}
  @font-face
  	{font-family:"Arial MT";
  	mso-font-alt:Arial;
  	mso-font-charset:1;
  	mso-generic-font-family:swiss;
  	mso-font-pitch:variable;
  	mso-font-signature:0 0 0 0 0 0;}
   /* Style Definitions */
   p.MsoNormal, li.MsoNormal, div.MsoNormal
  	{mso-style-unhide:no;
  	mso-style-qformat:yes;
  	mso-style-parent:"";
  	margin:0cm;
  	margin-bottom:.0001pt;
  	mso-pagination:none;
  	text-autospace:none;
  	font-size:11.0pt;
  	font-family:"Arial",sans-serif;
  	mso-fareast-font-family:Arial;
  	mso-ansi-language:EN-US;
  	mso-fareast-language:EN-US;}
  p.MsoTitle, li.MsoTitle, div.MsoTitle
  	{mso-style-priority:10;
  	mso-style-unhide:no;
  	mso-style-qformat:yes;
  	margin-top:0cm;
  	margin-right:0cm;
  	margin-bottom:0cm;
  	margin-left:10.95pt;
  	margin-bottom:.0001pt;
  	line-height:13.8pt;
  	mso-line-height-rule:exactly;
  	mso-pagination:none;
  	text-autospace:none;
  	font-size:12.0pt;
  	font-family:"Times New Roman",serif;
  	mso-fareast-font-family:"Times New Roman";
  	mso-ansi-language:EN-US;
  	mso-fareast-language:EN-US;
  	font-weight:bold;}
  p.MsoBodyText, li.MsoBodyText, div.MsoBodyText
  	{mso-style-priority:1;
  	mso-style-unhide:no;
  	mso-style-qformat:yes;
  	margin-top:0cm;
  	margin-right:0cm;
  	margin-bottom:0cm;
  	margin-left:10.95pt;
  	margin-bottom:.0001pt;
  	mso-pagination:none;
  	text-autospace:none;
  	font-size:8.0pt;
  	font-family:"Arial MT",sans-serif;
  	mso-fareast-font-family:"Arial MT";
  	mso-bidi-font-family:"Arial MT";
  	mso-ansi-language:EN-US;
  	mso-fareast-language:EN-US;}
  p.MsoListParagraph, li.MsoListParagraph, div.MsoListParagraph
  	{mso-style-priority:1;
  	mso-style-unhide:no;
  	mso-style-qformat:yes;
  	margin:0cm;
  	margin-bottom:.0001pt;
  	mso-pagination:none;
  	text-autospace:none;
  	font-size:11.0pt;
  	font-family:"Arial",sans-serif;
  	mso-fareast-font-family:Arial;
  	mso-ansi-language:EN-US;
  	mso-fareast-language:EN-US;}
  p.TableParagraph, li.TableParagraph, div.TableParagraph
  	{mso-style-name:"Table Paragraph";
  	mso-style-priority:1;
  	mso-style-unhide:no;
  	mso-style-qformat:yes;
  	margin:0cm;
  	margin-bottom:.0001pt;
  	mso-pagination:none;
  	text-autospace:none;
  	font-size:11.0pt;
  	font-family:"Arial",sans-serif;
  	mso-fareast-font-family:Arial;
  	mso-ansi-language:EN-US;
  	mso-fareast-language:EN-US;}
  span.SpellE
  	{mso-style-name:"";
  	mso-spl-e:yes;}
  span.GramE
  	{mso-style-name:"";
  	mso-gram-e:yes;}
  .MsoChpDefault
  	{mso-style-type:export-only;
  	mso-default-props:yes;
  	font-family:"Calibri",sans-serif;
  	mso-ascii-font-family:Calibri;
  	mso-ascii-theme-font:minor-latin;
  	mso-fareast-font-family:Calibri;
  	mso-fareast-theme-font:minor-latin;
  	mso-hansi-font-family:Calibri;
  	mso-hansi-theme-font:minor-latin;
  	mso-bidi-font-family:"Times New Roman";
  	mso-bidi-theme-font:minor-bidi;
  	mso-ansi-language:EN-US;
  	mso-fareast-language:EN-US;}
  .MsoPapDefault
  	{mso-style-type:export-only;
  	mso-pagination:none;
  	text-autospace:none;}
  @page WordSection1
  	{size:842.0pt 595.0pt;
  	mso-page-orientation:landscape;
  	margin:29.0pt 62.0pt 14.0pt 61.0pt;
  	mso-header-margin:36.0pt;
  	mso-footer-margin:36.0pt;
  	mso-paper-source:0;}
  div.WordSection1
  	{page:WordSection1;}
  @page WordSection2
  	{size:842.0pt 595.0pt;
  	mso-page-orientation:landscape;
  	margin:29.0pt 62.0pt 14.0pt 61.0pt;
  	mso-header-margin:36.0pt;
  	mso-footer-margin:36.0pt;
  	mso-columns:2 not-even 87.3pt 428.2pt 203.5pt;
  	mso-paper-source:0;}
  div.WordSection2
  	{page:WordSection2;}
  @page WordSection3
  	{size:842.0pt 595.0pt;
  	mso-page-orientation:landscape;
  	margin:29.0pt 62.0pt 14.0pt 61.0pt;
  	mso-header-margin:36.0pt;
  	mso-footer-margin:36.0pt;
  	mso-paper-source:0;}
  div.WordSection3
  	{page:WordSection3;}
  -->
  </style>
  <!--[if gte mso 10]>
  <style>
   /* Style Definitions */
   table.MsoNormalTable
  	{mso-style-name:"Table Normal";
  	mso-tstyle-rowband-size:0;
  	mso-tstyle-colband-size:0;
  	mso-style-noshow:yes;
  	mso-style-priority:99;
  	mso-style-parent:"";
  	mso-padding-alt:0cm 5.4pt 0cm 5.4pt;
  	mso-para-margin:0cm;
  	mso-para-margin-bottom:.0001pt;
  	mso-pagination:none;
  	text-autospace:none;
  	font-size:11.0pt;
  	font-family:"Calibri",sans-serif;
  	mso-ascii-font-family:Calibri;
  	mso-ascii-theme-font:minor-latin;
  	mso-hansi-font-family:Calibri;
  	mso-hansi-theme-font:minor-latin;
  	mso-ansi-language:EN-US;
  	mso-fareast-language:EN-US;}
  </style>
  <![endif]--><!--[if gte mso 9]><xml>
   <o:shapedefaults v:ext="edit" spidmax="1050"/>
  </xml><![endif]--><!--[if gte mso 9]><xml>
   <o:shapelayout v:ext="edit">
    <o:idmap v:ext="edit" data="1"/>
   </o:shapelayout></xml><![endif]-->
</head>
<body lang=EN-MY style='tab-interval:36.0pt'>
  <div>
    <table class=MsoNormalTable border=0 cellspacing=0 cellpadding=0 width='99%' style='margin-left:5.8pt;border-collapse:collapse;mso-table-layout-alt:fixed;border:none;mso-border-alt:solid black .5pt;mso-yfti-tbllook:480;mso-padding-alt:0cm 0cm 0cm 0cm;mso-border-insideh:.5pt solid black;mso-border-insidev:.5pt solid black'>
     <tr style='mso-yfti-irow:0;mso-yfti-firstrow:yes;height:43.3pt'>
       <td>
         <img style="margin-left:10pt" height=60 src="src/images/mtd.png">
       </td>
       <td align=right style="style='text-align: right;">
         <table width=150 style="margin-right:20pt">
           <tr>
             <td style='text-align: center;border:solid black 1.0pt;'>Appendix 16</td>
           </tr>
         </table>
       </td>
     </tr>
     <tr style='mso-yfti-irow:0;mso-yfti-firstrow:yes;height:30pt'>
       <td valign=top>
         <p class=MsoTitle><span lang=EN-US>MTD GROUP</span></p>
       </td>
       <td align=right valign=bottom style="style='text-align: right;">
         <p class=MsoNormal style='margin-top:8.5pt;margin-right:30pt;margin-bottom:0cm;margin-left:0pt;margin-bottom:.0001pt'>
           <b style='mso-bidi-font-weight:normal'>
             <span lang=EN-US style='font-size:10.0pt;mso-bidi-font-size:11.0pt'>REF NO. <u><?php echo $id;?></u></span>
           </b>
         </p>
       </td>
     </tr>
    </table>
    <table width="99%" class=MsoNormalTable border=0 cellspacing=0 cellpadding=0 style='margin-left:5.8pt;border-collapse:collapse;mso-table-layout-alt:fixed;border:none;mso-border-alt:solid black .5pt;mso-yfti-tbllook:480;mso-padding-alt:0cm 0cm 0cm 0cm;mso-border-insideh:.5pt solid black;mso-border-insidev:.5pt solid black'>
      <tr style='mso-yfti-irow:0;mso-yfti-firstrow:yes;height:40pt'>
        <td colspan=9 valign=top style='border:solid black 1.0pt;mso-border-left-alt:solid black .5pt;mso-border-bottom-alt:solid black .5pt;mso-border-right-alt:solid black .5pt;background:#CCFFFF;padding:0cm 0cm 0cm 0cm;height:43.3pt'>
          <p class=TableParagraph style='margin-top:.55pt'><b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-size:7.5pt;mso-bidi-font-size:11.0pt'><o:p>&nbsp;</o:p></span></b></p>
          <p class=TableParagraph align=center style='margin-top:0cm;margin-right:278.6pt;margin-bottom:0cm;margin-left:279.95pt;margin-bottom:.0001pt;text-align:center'>
            <b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;color:black;mso-color-alt:windowtext'>MTD GROUP</span></b>
          </p>
          <p class=TableParagraph align=center style='margin-top:0cm;margin-right:278.6pt;margin-bottom:0cm;margin-left:279.95pt;margin-bottom:.0001pt;text-align:center'>
            <b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;color:black;mso-color-alt:windowtext'>TOLL SYSTEM ACCESS FORM (TSAF)</span></b>
          </p>
        </td>
      </tr>
      <tr style='mso-yfti-irow:1;height:18.3pt'>
        <td valign=top style='border:solid black 1.0pt;border-top:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;background:#B3B3B3;padding:0cm 0cm 0cm 0cm;height:18.3pt'>
          <p class=TableParagraph align=center style='margin-top:4.25pt;margin-right:5.45pt;margin-bottom:0cm;margin-left:5.95pt;margin-bottom:.0001pt;text-align:center'>
            <b style='mso-bidi-font-weight:normal'>
              <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;color:black;mso-color-alt:windowtext'>NO</span>
            </b>
          </p>
        </td>
        <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;background:#B3B3B3;padding:0cm 0cm 0cm 0cm;height:18.3pt'>
          <p class=TableParagraph align=center style='margin-top:4.25pt;margin-right:5.45pt;margin-bottom:0cm;margin-left:5.95pt;margin-bottom:.0001pt;text-align:center'>
            <b style='mso-bidi-font-weight:normal'>
              <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;color:black;mso-color-alt:windowtext'>*TYPE</span>
            </b>
          </p>
        </td>
        <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;background:#B3B3B3;padding:0cm 0cm 0cm 0cm;height:18.3pt'>
          <p class=TableParagraph align=center style='margin-top:4.25pt;margin-right:5.45pt;margin-bottom:0cm;margin-left:5.95pt;margin-bottom:.0001pt;text-align:center'>
            <b style='mso-bidi-font-weight:normal'>
              <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;color:black;mso-color-alt:windowtext'>NAME</span>
            </b>
          </p>
        </td>
        <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;background:#B3B3B3;padding:0cm 0cm 0cm 0cm;height:18.3pt'>
          <p class=TableParagraph align=center style='margin-top:4.25pt;margin-right:5.45pt;margin-bottom:0cm;margin-left:5.95pt;margin-bottom:.0001pt;text-align:center'>
            <b style='mso-bidi-font-weight:normal'>
              <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;color:black;mso-color-alt:windowtext'>POSITION</span>
            </b>
          </p>
        </td>
        <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;background:#B3B3B3;padding:0cm 0cm 0cm 0cm;height:18.3pt'>
          <p class=TableParagraph align=center style='margin-top:4.25pt;margin-right:5.45pt;margin-bottom:0cm;margin-left:5.95pt;margin-bottom:.0001pt;text-align:center'>
            <b style='mso-bidi-font-weight:normal'>
              <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;color:black;mso-color-alt:windowtext'>*LOC/LEVEL ACCESS</span>
            </b>
          </p>
        </td>
        <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;background:#B3B3B3;padding:0cm 0cm 0cm 0cm;height:18.3pt'>
          <p class=TableParagraph align=center style='margin-top:4.25pt;margin-right:5.45pt;margin-bottom:0cm;margin-left:5.95pt;margin-bottom:.0001pt;text-align:center'>
            <b style='mso-bidi-font-weight:normal'>
              <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;color:black;mso-color-alt:windowtext'>BADGE ID</span>
            </b>
          </p>
        </td>
        <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;background:#B3B3B3;padding:0cm 0cm 0cm 0cm;height:18.3pt'>
          <p class=TableParagraph align=center style='margin-top:4.25pt;margin-right:5.45pt;margin-bottom:0cm;margin-left:5.95pt;margin-bottom:.0001pt;text-align:center'>
            <b style='mso-bidi-font-weight:normal'>
              <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;color:black;mso-color-alt:windowtext'>W.E.F</span>
            </b>
          </p>
        </td>
        <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;background:#B3B3B3;padding:0cm 0cm 0cm 0cm;height:18.3pt'>
          <p class=TableParagraph align=center style='margin-top:4.25pt;margin-right:5.45pt;margin-bottom:0cm;margin-left:5.95pt;margin-bottom:.0001pt;text-align:center'>
            <b style='mso-bidi-font-weight:normal'>
              <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;color:black;mso-color-alt:windowtext'>QTY CARD</span>
            </b>
          </p>
        </td>
        <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;background:#B3B3B3;padding:0cm 0cm 0cm 0cm;height:18.3pt'>
          <p class=TableParagraph align=center style='margin-top:4.25pt;margin-right:5.45pt;margin-bottom:0cm;margin-left:5.95pt;margin-bottom:.0001pt;text-align:center'>
            <b style='mso-bidi-font-weight:normal'>
              <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;color:black;mso-color-alt:windowtext'>REMARKS</span>
            </b>
          </p>
        </td>
      </tr>
     <?php
      $count = 1;
      $result = executeQuery("SELECT * FROM form LEFT JOIN post ON post_id=form_post_id WHERE form_ref_no='$id'");
      $date = "";
      while($row = $result->fetch()){
        $date = $row['form_badge_date'];
     ?>
     <tr style='mso-yfti-irow:2;height:14.6pt'>
       <td valign=top style='border:solid black 1.0pt;border-top:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:14.6pt'>
        <p class=TableParagraph align=center style='margin-top:2.45pt;margin-right:0cm;margin-bottom:0cm;margin-left:.4pt;margin-bottom:.0001pt;text-align:center'>
          <b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt'><?php echo $count++;?></span></b>
        </p>
      </td>
      <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:14.6pt'>
        <p class=TableParagraph align=center style='margin-top:2.45pt;margin-right:0cm;margin-bottom:0cm;margin-left:.4pt;margin-bottom:.0001pt;text-align:center'>
          <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt'><?php showType($row['form_type_id']);?></span>
        </p>
      </td>
      <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:14.6pt'>
        <p class=TableParagraph style='margin-top:2.45pt;margin-right:0cm;margin-bottom:0cm;margin-left:2pt;margin-bottom:.0001pt;'>
          <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt'><?php echo $row['form_username'];?></span>
        </p>
      </td>
      <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:14.6pt'>
        <p class=TableParagraph align=center style='margin-top:2.45pt;margin-right:0cm;margin-bottom:0cm;margin-left:.4pt;margin-bottom:.0001pt;text-align:center'>
          <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt'><?php echo $row['post_desc_code'];?></span>
        </p>
      </td>
      <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:14.6pt'>
        <p class=TableParagraph align=center style='margin-top:2.45pt;margin-right:0cm;margin-bottom:0cm;margin-left:.4pt;margin-bottom:.0001pt;text-align:center'>
          <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt'><?php echo getLocation($row['form_loc_id']);?></span>
        </p>
      </td>
      <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:14.6pt'>
        <p class=TableParagraph align=center style='margin-top:2.45pt;margin-right:0cm;margin-bottom:0cm;margin-left:.4pt;margin-bottom:.0001pt;text-align:center'>
          <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt'><?php echo $row['form_badge_no'];?></span>
        </p>
      </td>
      <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:14.6pt'>
        <p class=TableParagraph align=center style='margin-top:2.45pt;margin-right:0cm;margin-bottom:0cm;margin-left:.4pt;margin-bottom:.0001pt;text-align:center'>
          <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt'><?php echo displayDate($row['form_date_join'],"d M Y");?></span>
        </p>
      </td>
      <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:14.6pt'>
        <p class=TableParagraph align=center style='margin-top:2.45pt;margin-right:0cm;margin-bottom:0cm;margin-left:.4pt;margin-bottom:.0001pt;text-align:center'>
          <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt'><?php echo $row['form_quantity'];?></span>
        </p>
      </td>
      <td valign=top style='border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:14.6pt'>
        <p class=TableParagraph style='margin-top:2.45pt;margin-right:0cm;margin-bottom:0cm;margin-left:2pt;margin-bottom:.0001pt;'>
          <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt'><?php echo $row['form_remark'];?></span>
        </p>
      </td>
    </tr>
    <?php }
    $result = executeQuery("SELECT * FROM reference WHERE ref_code='$id'");
    $row = $result->fetch();
    ?>
   <tr style='mso-yfti-irow:7;height:24.05pt'>
    <td colspan=10 valign=top style='border:solid black 1.0pt;border-top:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;background:#CCFFFF;padding:0cm 0cm 0cm 0cm;height:24.05pt'>
      <p class=TableParagraph style='margin-top:.3pt'><b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-size:7.5pt;mso-bidi-font-size:11.0pt'><o:p>&nbsp;</o:p></span></b></p>
      <p class=TableParagraph style='margin-left:5.35pt'><b style='mso-bidi-font-weight:normal'>
        <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;color:black;mso-color-alt:windowtext'>ATMSB REQUEST</span>
      </b></p>
    </td>
   </tr>
   <tr style='mso-yfti-irow:8;height:110.35pt'>
    <td colspan=7 valign=top style='width:489.8pt;border:solid black 1.0pt;border-top:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:110.35pt'>
      <table border=0 width=95%>
        <tr>
          <td width=15%>
            <p class=TableParagraph style='margin-top:0cm;margin-right:29.55pt;margin-bottom:0cm;margin-left:5.35pt;margin-bottom:.0001pt;line-height:200%;tab-stops:59.35pt 64.4pt 255.35pt 270.9pt 304.65pt 457.3pt'>
              <b style='mso-bidi-font-weight:normal'>
                <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'>Request By</span>
              </b>
            </p>
          </td>
          <td style='border:solid black 1.0pt;border-top:none;border-left:none;border-right:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;'>
            <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'><?php echo getUsername($row['ref_request_by']);?></span>
          </td>
          <td align=center width=10%>
            <p class=TableParagraph style='margin-top:0cm;margin-right:29.55pt;margin-bottom:0cm;margin-left:5.35pt;margin-bottom:.0001pt;line-height:200%;tab-stops:59.35pt 64.4pt 255.35pt 270.9pt 304.65pt 457.3pt'>
              <b style='mso-bidi-font-weight:normal'>
                <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'>Date</span>
              </b>
            </p>
          </td>
          <td width=20% style='border:solid black 1.0pt;border-top:none;border-left:none;border-right:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;'>
            <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'><?php echo displayDate($row['ref_date'],"d M Y h:i A");?></span>
          </td>
        </tr>
        <tr>
          <td>
            <p class=TableParagraph style='margin-top:0cm;margin-right:29.55pt;margin-bottom:0cm;margin-left:5.35pt;margin-bottom:.0001pt;line-height:200%;tab-stops:59.35pt 64.4pt 255.35pt 270.9pt 304.65pt 457.3pt'>
              <b style='mso-bidi-font-weight:normal'>
                <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'>Remarks</span>
              </b>
            </p>
          </td>
          <td colspan=3  style='border:solid black 1.0pt;border-top:none;border-left:none;border-right:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;'>
            <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'><?php echo nl2br($row['ref_remark']);?></span>
          </td>
        </tr>
      </table>
    </td>
    <td colspan=2 align=center valign=top style='width:216.8pt;border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;mso-border-top-alt:solid black .5pt;mso-border-left-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:110.35pt'>
      <table width=80%>
        <tr>
          <td align=center>
            <p class=TableParagraph style='margin-top:0cm;margin-right:29.55pt;margin-bottom:0cm;margin-left:5.35pt;margin-bottom:.0001pt;line-height:200%;tab-stops:59.35pt 64.4pt 255.35pt 270.9pt 304.65pt 457.3pt'>
              <b style='mso-bidi-font-weight:normal'>
                <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'>Checked By:</span>
              </b>
            </p>
          </td>
        </tr>
        <tr>
          <td style='border:solid black 1.0pt;border-top:none;border-left:none;border-right:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:15pt;' align=center>
            <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'><?php echo getUsername($row['ref_review_by']);?><br><sup><?php echo displayDate($row['ref_review_date'],"d M Y h:i A");?></sup></span>
          </td>
        </tr>
        <tr>
          <td align=center><b><sup>(HOS / Supervisor / Sr. Executive)</sup></b></td>
        </tr>
        <tr>
          <td align=center>
            <p class=TableParagraph style='margin-top:0cm;margin-right:29.55pt;margin-bottom:0cm;margin-left:5.35pt;margin-bottom:.0001pt;line-height:200%;tab-stops:59.35pt 64.4pt 255.35pt 270.9pt 304.65pt 457.3pt'>
              <b style='mso-bidi-font-weight:normal'>
                <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'>Approved By:</span>
              </b>
            </p>
          </td>
        </tr>
        <tr>
          <td style='border:solid black 1.0pt;border-top:none;border-left:none;border-right:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:15pt;' align=center>
            <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'><?php echo getUsername($row['ref_approve_by']);?><br><sup><?php echo displayDate($row['ref_approve_date'],"d M Y h:i A");?></sup></span>
          </td>
        </tr>
        <tr>
          <td align=center><b><sup>(HOD / HOS)</sup></b></td>
        </tr>
      </table>
    </td>
   </tr>
        <tr style='mso-yfti-irow:7;height:24.05pt'>
          <td colspan=9 valign=top style='border:solid black 1pt;border-top:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;background:#CCFFFF;padding:0cm 0cm 0cm 0cm;height:24.05pt'>
            <p class=TableParagraph style='margin-top:.3pt'><b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-size:7.5pt;mso-bidi-font-size:11.0pt'><o:p>&nbsp;</o:p></span></b></p>
            <p class=TableParagraph style='margin-left:5.35pt'><b style='mso-bidi-font-weight:normal'>
              <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;color:black;mso-color-alt:windowtext'>IT DEPT USE</span>
            </b></p>
          </td>
        </tr>
        <tr style='mso-yfti-irow:10;mso-yfti-lastrow:yes;height:156.3pt'>
          <td colspan=9 valign=top style='border:solid black 1.0pt;border-top:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;height:156.3pt'>
            <table border=0 width=98%>
              <tr>
                <td width=14%>
                  <p class=TableParagraph style='margin-top:0cm;margin-right:29.55pt;margin-bottom:0cm;margin-left:5.35pt;margin-bottom:.0001pt;line-height:200%;tab-stops:59.35pt 64.4pt 255.35pt 270.9pt 304.65pt 457.3pt'>
                    <b style='mso-bidi-font-weight:normal'>
                      <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'>Reference(s)</span>
                    </b>
                  </p>
                </td>
                <td width=1%>:</td>
                <td width=35% style='border:solid black 1.0pt;border-top:none;border-left:none;border-right:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;'>
                  <?php echo $row['ref_it_reference'];?>
                </td>
                <td width=14% align=right>
                  <p class=TableParagraph style='margin-top:0cm;margin-right:29.55pt;margin-bottom:0cm;margin-left:5.35pt;margin-bottom:.0001pt;line-height:200%;tab-stops:59.35pt 64.4pt 255.35pt 270.9pt 304.65pt 457.3pt'>
                    <b style='mso-bidi-font-weight:normal'>
                      <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'>Ref. No.</span>
                    </b>
                  </p>
                </td>
                <td width=1%>:</td>
                <td width=35% style='border:solid black 1.0pt;border-top:none;border-left:none;border-right:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;' align=center>
                  <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'><?php echo $id;?></span>
                </td>
              </tr>
              <tr>
                <td>
                  <p class=TableParagraph style='margin-top:0cm;margin-right:29.55pt;margin-bottom:0cm;margin-left:5.35pt;margin-bottom:.0001pt;line-height:200%;tab-stops:59.35pt 64.4pt 255.35pt 270.9pt 304.65pt 457.3pt'>
                    <b style='mso-bidi-font-weight:normal'>
                      <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'>Handled By</span>
                    </b>
                  </p>
                </td>
                <td>:</td>
                <td style='border:solid black 1.0pt;border-top:none;border-left:none;border-right:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;'>
                  <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'><?php echo handle($id);?></span>
                </td>
                <td align=right>
                  <p class=TableParagraph style='margin-top:0cm;margin-right:29.55pt;margin-bottom:0cm;margin-left:5.35pt;margin-bottom:.0001pt;line-height:200%;tab-stops:59.35pt 64.4pt 255.35pt 270.9pt 304.65pt 457.3pt'>
                    <b style='mso-bidi-font-weight:normal'>
                      <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'>Date / Time Uploaded</span>
                    </b>
                  </p>
                </td>
                <td>:</td>
                <td style='border:solid black 1.0pt;border-top:none;border-left:none;border-right:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;' align=center>
                  <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'><?php echo displayDate($date,"d M Y");?></span>
                </td>
              </tr>
              <tr>
                <td>
                  <p class=TableParagraph style='margin-top:0cm;margin-right:29.55pt;margin-bottom:0cm;margin-left:5.35pt;margin-bottom:.0001pt;line-height:200%;tab-stops:59.35pt 64.4pt 255.35pt 270.9pt 304.65pt 457.3pt'>
                    <b style='mso-bidi-font-weight:normal'>
                      <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'>Status</span>
                    </b>
                  </p>
                </td>
                <td>:</td>
                <td style='border:solid black 1.0pt;border-top:none;border-left:none;border-right:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;'>
                  <?php echo $row['ref_it_status'];?>
                </td>
                <td align=right>
                  <p class=TableParagraph style='margin-top:0cm;margin-right:29.55pt;margin-bottom:0cm;margin-left:5.35pt;margin-bottom:.0001pt;line-height:200%;tab-stops:59.35pt 64.4pt 255.35pt 270.9pt 304.65pt 457.3pt'>
                    <b style='mso-bidi-font-weight:normal'>
                      <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'>Checked By</span>
                    </b>
                  </p>
                </td>
                <td>:</td>
                <td style='border:solid black 1.0pt;border-top:none;border-left:none;border-right:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;' align=center>
                  <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'><?php echo getUsername($row['ref_check_by']);?> (<?php echo displayDate($row['ref_check_date'],"d M Y h:i A");?>)</span>
                </td>
              </tr>
              <tr>
                <td colspan=5>&nbsp;</td>
                <td align=center><b><sup>(Jr Executive / Executive)</sup></b></td>
              </tr>
              <tr>
                <td>
                  <p class=TableParagraph style='margin-top:0cm;margin-right:29.55pt;margin-bottom:0cm;margin-left:5.35pt;margin-bottom:.0001pt;line-height:200%;tab-stops:59.35pt 64.4pt 255.35pt 270.9pt 304.65pt 457.3pt'>
                    <b style='mso-bidi-font-weight:normal'>
                      <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'>Remark(s)</span>
                    </b>
                  </p>
                </td>
                <td>:</td>
                <td style='border:solid black 1.0pt;border-top:none;border-left:none;border-right:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;'>
                  <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'><?php echo nl2br($row['ref_set_remark']);?></span>
                </td>
                <td align=right>
                  <p class=TableParagraph style='margin-top:0cm;margin-right:29.55pt;margin-bottom:0cm;margin-left:5.35pt;margin-bottom:.0001pt;line-height:200%;tab-stops:59.35pt 64.4pt 255.35pt 270.9pt 304.65pt 457.3pt'>
                    <b style='mso-bidi-font-weight:normal'>
                      <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'>Verified By</span>
                    </b>
                  </p>
                </td>
                <td>:</td>
                <td style='border:solid black 1.0pt;border-top:none;border-left:none;border-right:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;' align=center>
                  <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'><?php echo getUsername($row['ref_verify_by']);?> (<?php echo displayDate($row['ref_verify_date'],"d M Y h:i A");?>)</span>
                </td>
              </tr>
              <tr>
                <td colspan=5></td>
                <td align=center><b><sup>(HOS / Supervisor / Sr. Executive)</sup></b></td>
              </tr>
              <tr>
                <td colspan=3>&nbsp;</td>
                <td align=right>
                  <p class=TableParagraph style='margin-top:0cm;margin-right:29.55pt;margin-bottom:0cm;margin-left:5.35pt;margin-bottom:.0001pt;line-height:200%;tab-stops:59.35pt 64.4pt 255.35pt 270.9pt 304.65pt 457.3pt'>
                    <b style='mso-bidi-font-weight:normal'>
                      <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'>Approved By</span>
                    </b>
                  </p>
                </td>
                <td>:</td>
                <td style='border:solid black 1.0pt;border-top:none;border-left:none;border-right:none;mso-border-top-alt:solid black .5pt;mso-border-alt:solid black .5pt;padding:0cm 0cm 0cm 0cm;' align=center>
                  <span lang=EN-US style='font-size:8.0pt;mso-bidi-font-size:11.0pt;line-height:200%'><?php echo getUsername($row['ref_approved_by']);?> (<?php echo displayDate($row['ref_approved_date'],"d M Y h:i A");?>)</span>
                </td>
              </tr>
              <tr>
                <td colspan=5></td>
                <td align=center><b><sup>(HOD / Manager / Gen. Manager)</sup></b></td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
      <p class=MsoBodyText style='margin-top:5.35pt;tab-stops:122.2pt 408.15pt 514.0pt'>
        <b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-family:"Times New Roman",serif;mso-hansi-font-family:"Arial MT";mso-bidi-font-family:"Arial MT"'>*<span class=GramE>Legend<span style='font-weight:normal'>:</span></span></span></b> AI : Active New BC : Badge New Card RI : Reactive ID RB : Rebadge Card ID : Inactive ID AS : Activate Service DS : Disabled Service
      </p>
      <p class=MsoBodyText>
        <b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-family:"Arial",sans-serif;mso-hansi-font-family:"Arial MT";mso-bidi-font-family:"Arial MT"'>1</span></b>. Toll Collector
        <b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-family:"Arial",sans-serif;mso-hansi-font-family:"Arial MT";mso-bidi-font-family:"Arial MT"'>2</span></b>. Supervisor
        <b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-family:"Arial",sans-serif;mso-hansi-font-family:"Arial MT";mso-bidi-font-family:"Arial MT"'>3</span></b>. System
        <b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-family:"Arial",sans-serif;mso-hansi-font-family:"Arial MT";mso-bidi-font-family:"Arial MT"'>4</span></b>. Assist Supervisor
        <b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-family:"Arial",sans-serif;mso-hansi-font-family:"Arial MT";mso-bidi-font-family:"Arial MT"'>5</span></b>. Maintenance
        <b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-family:"Arial",sans-serif;mso-hansi-font-family:"Arial MT";mso-bidi-font-family:"Arial MT"'>6</span></b>. Monotoring Executive
        <b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-family:"Arial",sans-serif;mso-hansi-font-family:"Arial MT";mso-bidi-font-family:"Arial MT"'>7</span></b>. Operational Executive
        <b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-family:"Arial",sans-serif;mso-hansi-font-family:"Arial MT";mso-bidi-font-family:"Arial MT"'>8</span></b>. IT Personnel
        <b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-family:"Arial",sans-serif;mso-hansi-font-family:"Arial MT";mso-bidi-font-family:"Arial MT"'>9</span></b>. Dist Centre Officer
        <b style='mso-bidi-font-weight:normal'><span lang=EN-US style='font-family:"Arial",sans-serif;mso-hansi-font-family:"Arial MT";mso-bidi-font-family:"Arial MT"'>10</span></b>. Operational Manager
      </p>
    </div>
  </body>
</html>
<?php }?>
