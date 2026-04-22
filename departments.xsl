<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:template match="/">
        <table>
            <thead>
                <tr>
                    <th>Dept ID</th>
                    <th>Department Name</th>
                    <th>Head of Dept</th>
                    <th>Location</th>
                </tr>
            </thead>
            <tbody>
                <xsl:for-each select="college/department">
                    <tr>
                        <td><xsl:value-of select="id"/></td>
                        <td><xsl:value-of select="name"/></td>
                        <td><xsl:value-of select="head"/></td>
                        <td><xsl:value-of select="location"/></td>
                    </tr>
                </xsl:for-each>
            </tbody>
        </table>
    </xsl:template>
</xsl:stylesheet>
