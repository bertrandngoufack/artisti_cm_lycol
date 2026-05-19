FROM httpd:2.4

RUN sed -i \
    -e 's/^#LoadModule rewrite_module/LoadModule rewrite_module/' \
    -e 's/^#LoadModule proxy_module/LoadModule proxy_module/' \
    -e 's/^#LoadModule proxy_fcgi_module/LoadModule proxy_fcgi_module/' \
    /usr/local/apache2/conf/httpd.conf \
    && echo 'Include conf/extra/lycol.conf' >> /usr/local/apache2/conf/httpd.conf

COPY apache/lycol.conf /usr/local/apache2/conf/extra/lycol.conf
