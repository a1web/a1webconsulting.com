{literal}
<style type="text/css">
tr.even  { background: #eef; }
tfoot { border-top: solid #00f; }
</style>
{/literal}   

<table>
<tfoot>
<tr><td>IP:</td><td><a href="http://www.geo-location.com/cgi-bin/index.cgi?s={$ipaddress}">{$ipaddress}</a></td></tr>
<tr class="even"><td>Host:</td><td>{$hostname}</td></tr>
<tr><td>Referrer:</td><td>{$referrer}</td></tr>
<tr class="even"><td>Browser/OS:</td><td>{$browser}</td></tr>
</tfoot>
<tbody>
<tr><td>Name:</td><td>{$name}</td></tr>
<tr class="even"><td>Email:</td><td><a href="mailto:{$emailaddress}">{$emailaddress}</a></td></tr>
<tr><td>Message:</td><td>{$message}</td></tr>
</tbody>
</table>
