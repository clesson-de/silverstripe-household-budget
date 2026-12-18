<table cellpadding="3">
    <thead><tr>
        <th width="20%">$DescriptionLabel.XML</th><th width="14%">$CounterpartyLabel.XML</th>
        <th width="15%">$AccountLabel.XML</th><th width="12%">$AmountLabel.XML</th>
        <th width="9%">$OccurrencesLabel.XML</th><th width="16%">$MonthsLabel.XML</th>
        <th width="14%">$TotalLabel.XML</th>
    </tr></thead>
    <tbody><% loop $Rows %>
        <tr>
            <td width="20%">$Description.XML</td><td width="14%">$Counterparty.XML</td><td width="15%">$Account.XML</td>
            <td width="12%" align="right">$Amount.XML</td><td width="9%" align="right">$Occurrences.XML</td>
            <td width="16%">$Months.XML</td><td width="14%" align="right">$Total.XML</td>
        </tr>
    <% end_loop %></tbody>
</table>
