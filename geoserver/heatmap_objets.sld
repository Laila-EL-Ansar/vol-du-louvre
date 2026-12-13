<?xml version="1.0" encoding="UTF-8"?>
<!--
  Style "heatmap_objets" : carte de chaleur des objets du jeu (mode triche).
  La transformation vec:Heatmap (extension WPS) calcule, côté GeoServer,
  une densité à partir des points de la couche, puis la colore.
  Le rayon est en pixels : 40 px convient à nos objets, espacés de 200 m à 2 km
  dans Paris. Il peut être changé dans l'URL WMS avec env=rayon:60.
-->
<StyledLayerDescriptor version="1.0.0"
    xmlns="http://www.opengis.net/sld"
    xmlns:ogc="http://www.opengis.net/ogc"
    xmlns:xlink="http://www.w3.org/1999/xlink"
    xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
    xsi:schemaLocation="http://www.opengis.net/sld http://schemas.opengis.net/sld/1.0.0/StyledLayerDescriptor.xsd">
  <NamedLayer>
    <Name>heatmap_objets</Name>
    <UserStyle>
      <Title>Carte de chaleur des objets</Title>
      <FeatureTypeStyle>
        <Transformation>
          <ogc:Function name="vec:Heatmap">
            <!-- Données d'entrée : les points de la couche -->
            <ogc:Function name="parameter">
              <ogc:Literal>data</ogc:Literal>
            </ogc:Function>
            <!-- Rayon d'influence de chaque objet, en pixels (40 par défaut) -->
            <ogc:Function name="parameter">
              <ogc:Literal>radiusPixels</ogc:Literal>
              <ogc:Function name="env">
                <ogc:Literal>rayon</ogc:Literal>
                <ogc:Literal>40</ogc:Literal>
              </ogc:Function>
            </ogc:Function>
            <!-- Taille des cellules de calcul : 4 px, bon compromis netteté / vitesse -->
            <ogc:Function name="parameter">
              <ogc:Literal>pixelsPerCell</ogc:Literal>
              <ogc:Literal>4</ogc:Literal>
            </ogc:Function>
            <!-- Emprise et taille de l'image demandée par la requête WMS -->
            <ogc:Function name="parameter">
              <ogc:Literal>outputBBOX</ogc:Literal>
              <ogc:Function name="env">
                <ogc:Literal>wms_bbox</ogc:Literal>
              </ogc:Function>
            </ogc:Function>
            <ogc:Function name="parameter">
              <ogc:Literal>outputWidth</ogc:Literal>
              <ogc:Function name="env">
                <ogc:Literal>wms_width</ogc:Literal>
              </ogc:Function>
            </ogc:Function>
            <ogc:Function name="parameter">
              <ogc:Literal>outputHeight</ogc:Literal>
              <ogc:Function name="env">
                <ogc:Literal>wms_height</ogc:Literal>
              </ogc:Function>
            </ogc:Function>
          </ogc:Function>
        </Transformation>
        <Rule>
          <RasterSymbolizer>
            <!-- Obligatoire pour la validation SLD, non utilisé par le calcul -->
            <Geometry>
              <ogc:PropertyName>geom</ogc:PropertyName>
            </Geometry>
            <Opacity>0.75</Opacity>
            <!-- Transparent loin des objets, puis jaune, orange et rouge près d'eux -->
            <ColorMap type="ramp">
              <ColorMapEntry color="#000000" quantity="0" opacity="0"/>
              <ColorMapEntry color="#000000" quantity="0.05" opacity="0"/>
              <ColorMapEntry color="#ffe066" quantity="0.2" opacity="0.6"/>
              <ColorMapEntry color="#ff9f1c" quantity="0.5" opacity="0.8"/>
              <ColorMapEntry color="#e63946" quantity="0.8" opacity="0.9"/>
              <ColorMapEntry color="#9d0208" quantity="1.0" opacity="1"/>
            </ColorMap>
          </RasterSymbolizer>
        </Rule>
      </FeatureTypeStyle>
    </UserStyle>
  </NamedLayer>
</StyledLayerDescriptor>
